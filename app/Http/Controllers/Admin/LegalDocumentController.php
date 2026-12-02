<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\LegalDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LegalDocumentController extends Controller
{
    public function index(): View
    {
        $legalDocs = LegalDocument::orderBy('id')->get();
        return view('admin.legal.index', compact('legalDocs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'authority' => ['required', 'string', 'max:120'],
            'number' => ['required', 'string', 'max:150'],
            'issued_date' => ['required', 'string', 'max:80'],
            'detail' => ['required', 'string'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $filePath = null;
        $fileSize = '1.9 MB • PDF';

        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filePath = $file->store('legal-documents', 'public');
            $mb = number_format($file->getSize() / 1048576, 1);
            $ext = strtoupper($file->getClientOriginalExtension());
            $fileSize = "{$mb} MB • {$ext}";
        }

        $doc = LegalDocument::create([
            'title' => $data['title'],
            'authority' => $data['authority'],
            'number' => $data['number'],
            'issued_date' => $data['issued_date'],
            'detail' => $data['detail'],
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'is_verified' => true,
            'is_public' => true,
            'stamp_color' => 'blue',
        ]);

        ActivityLog::record("Mengunggah dokumen legalitas baru \"{$doc->title}\"", 'Legalitas');

        return back()->with('toast_success', "Dokumen \"{$doc->title}\" berhasil diunggah dan terverifikasi!");
    }

    public function toggleVisibility(LegalDocument $legalDocument): RedirectResponse
    {
        $legalDocument->update(['is_public' => !$legalDocument->is_public]);
        $state = $legalDocument->is_public ? 'tampil di halaman publik' : 'arsip privat';

        return back()->with('toast_info', "Dokumen \"{$legalDocument->title}\" diubah menjadi {$state}.");
    }

    public function download(LegalDocument $legalDocument): StreamedResponse|RedirectResponse
    {
        if ($legalDocument->file_path && Storage::disk('public')->exists($legalDocument->file_path)) {
            return Storage::disk('public')->download($legalDocument->file_path);
        }

        return back()->with('toast_info', "Salinan PDF {$legalDocument->title} belum diunggah secara fisik (mode arsip demo).");
    }
}
