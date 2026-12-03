<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LegalDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegalDocumentController extends Controller
{
    public function index(): View
    {
        $legalDocs = LegalDocument::latest('updated_at')->get();
        $legalDocs->each(fn (LegalDocument $doc) => $doc->setAttribute('file_available', $this->documentExists($doc->file_path)));
        $publicCount = $legalDocs->where('is_public', true)->count();
        $reviewCount = $legalDocs->where('is_verified', false)->count();

        return view('admin.legal.index', compact('legalDocs', 'publicCount', 'reviewCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'authority' => ['required', 'string', 'max:120'],
            'number' => ['required', 'string', 'max:150'],
            'issued_date' => ['required', 'string', 'max:80'],
            'detail' => ['required', 'string', 'max:3000'],
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'is_verified' => ['sometimes', 'boolean'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $file = $request->file('document_file');
        $filePath = $file->store('legal-documents', 'local');
        if (! $filePath) {
            throw new RuntimeException('File dokumen gagal disimpan.');
        }

        $doc = LegalDocument::create([
            'title' => $data['title'],
            'authority' => $data['authority'],
            'number' => $data['number'],
            'issued_date' => $data['issued_date'],
            'detail' => $data['detail'],
            'file_path' => $filePath,
            'file_size' => $this->formatFileSize($file),
            'is_verified' => $data['is_verified'] ?? false,
            'is_public' => $data['is_public'] ?? false,
            'stamp_color' => 'blue',
        ]);

        ActivityLog::record("Mengunggah dokumen legalitas baru \"{$doc->title}\"", 'Legalitas');

        return back()->with('toast_success', "Dokumen \"{$doc->title}\" berhasil diunggah.");
    }

    public function update(Request $request, LegalDocument $legalDocument): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'authority' => ['required', 'string', 'max:120'],
            'number' => ['required', 'string', 'max:150'],
            'issued_date' => ['required', 'string', 'max:80'],
            'detail' => ['required', 'string', 'max:3000'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'remove_file' => ['sometimes', 'boolean'],
            'is_verified' => ['sometimes', 'boolean'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $willHaveFile = $request->hasFile('document_file')
            || (! $request->boolean('remove_file') && $this->documentExists($legalDocument->file_path));

        if (($data['is_public'] ?? false) && ! $willHaveFile) {
            return back()
                ->withErrors(['is_public' => 'Dokumen publik harus memiliki file yang tersedia.'])
                ->withInput();
        }

        $oldPath = $legalDocument->file_path;
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $newPath = $file->store('legal-documents', 'local');
            if (! $newPath) {
                throw new RuntimeException('File dokumen gagal disimpan.');
            }
            $legalDocument->file_path = $newPath;
            $legalDocument->file_size = $this->formatFileSize($file);
        } elseif ($request->boolean('remove_file')) {
            $legalDocument->file_path = null;
            $legalDocument->file_size = 'Tidak ada file';
        }

        $legalDocument->update([
            'title' => $data['title'],
            'authority' => $data['authority'],
            'number' => $data['number'],
            'issued_date' => $data['issued_date'],
            'detail' => $data['detail'],
            'file_path' => $legalDocument->file_path,
            'file_size' => $legalDocument->file_size,
            'is_verified' => $data['is_verified'] ?? false,
            'is_public' => $data['is_public'] ?? false,
        ]);

        if ($oldPath && $oldPath !== $legalDocument->file_path) {
            $this->deleteStoredFile($oldPath);
        }

        ActivityLog::record("Memperbarui dokumen legalitas \"{$legalDocument->title}\"", 'Legalitas');

        return back()->with('toast_success', "Dokumen \"{$legalDocument->title}\" berhasil diperbarui.");
    }

    public function destroy(LegalDocument $legalDocument): RedirectResponse
    {
        $title = $legalDocument->title;
        $filePath = $legalDocument->file_path;
        $legalDocument->delete();
        if ($filePath) {
            $this->deleteStoredFile($filePath);
        }

        ActivityLog::record("Menghapus dokumen legalitas \"{$title}\"", 'Hapus');

        return back()->with('toast_info', "Dokumen \"{$title}\" berhasil dihapus.");
    }

    public function toggleVisibility(LegalDocument $legalDocument): RedirectResponse
    {
        $nextVisibility = ! $legalDocument->is_public;
        if ($nextVisibility && ! $this->documentExists($legalDocument->file_path)) {
            return back()->with('toast_error', 'Unggah file dokumen terlebih dahulu sebelum menerbitkannya.');
        }

        $legalDocument->update(['is_public' => $nextVisibility]);
        $state = $legalDocument->is_public ? 'tampil di halaman publik' : 'arsip privat';

        ActivityLog::record("Mengubah visibilitas dokumen \"{$legalDocument->title}\" menjadi {$state}", 'Legalitas');

        return back()->with('toast_info', "Dokumen \"{$legalDocument->title}\" diubah menjadi {$state}.");
    }

    public function toggleVerification(LegalDocument $legalDocument): RedirectResponse
    {
        $legalDocument->update(['is_verified' => ! $legalDocument->is_verified]);
        $state = $legalDocument->is_verified ? 'sudah ditinjau admin' : 'belum ditinjau admin';

        ActivityLog::record("Dokumen legalitas \"{$legalDocument->title}\" {$state}", 'Legalitas');

        return back()->with('toast_info', "Status review dokumen \"{$legalDocument->title}\" diperbarui.");
    }

    public function viewPublicDocument(LegalDocument $legalDocument): StreamedResponse
    {
        abort_unless($legalDocument->is_public, 404);

        return $this->streamDocument($legalDocument, 'inline');
    }

    public function viewFile(LegalDocument $legalDocument): StreamedResponse
    {
        return $this->streamDocument($legalDocument, 'inline');
    }

    public function download(LegalDocument $legalDocument): StreamedResponse|RedirectResponse
    {
        $disk = $this->documentDisk($legalDocument->file_path);
        if ($disk) {
            return Storage::disk($disk)->download($legalDocument->file_path, $this->safeDownloadName($legalDocument));
        }

        return back()->with('toast_error', "File dokumen \"{$legalDocument->title}\" tidak ditemukan.");
    }

    private function streamDocument(LegalDocument $document, string $disposition): StreamedResponse
    {
        $disk = $this->documentDisk($document->file_path);
        abort_unless($disk, 404);

        $storage = Storage::disk($disk);
        $mimeType = $storage->mimeType($document->file_path) ?: 'application/octet-stream';

        return $storage->response(
            $document->file_path,
            $this->safeDownloadName($document),
            ['Content-Type' => $mimeType, 'X-Content-Type-Options' => 'nosniff'],
            $disposition
        );
    }

    private function documentExists(?string $path): bool
    {
        return $this->documentDisk($path) !== null;
    }

    private function documentDisk(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }

    private function deleteStoredFile(string $path): void
    {
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        }
    }

    private function formatFileSize(UploadedFile $file): string
    {
        $mb = number_format($file->getSize() / 1048576, 2);
        $extension = strtoupper($file->getClientOriginalExtension());

        return "{$mb} MB • {$extension}";
    }

    private function safeDownloadName(LegalDocument $document): string
    {
        $extension = pathinfo($document->file_path, PATHINFO_EXTENSION);
        $title = preg_replace('/[^A-Za-z0-9._-]+/', '-', $document->title);

        return $title . ($extension ? '.' . $extension : '');
    }
}
