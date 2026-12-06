<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EduApplicant;
use App\Support\EducationPrograms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(Request $request): View
    {
        $subTab = $request->query('tab', 'applicants');
        $subTab = in_array($subTab, ['applicants', 'cards', 'programs'], true) ? $subTab : 'applicants';
        $subTab = $subTab === 'programs' ? 'cards' : $subTab;
        $statusFilter = $request->query('status', 'Semua');
        $statusFilter = in_array($statusFilter, ['Semua', 'Baru', 'Wawancara', 'Diterima', 'Ditolak'], true)
            ? $statusFilter
            : 'Semua';

        $allApplicants = EduApplicant::latest()->get();
        $filteredApplicants = $statusFilter === 'Semua'
            ? $allApplicants
            : $allApplicants->where('status', $statusFilter)->values();

        $stats = [
            'baru' => $allApplicants->where('status', 'Baru')->count(),
            'wawancara' => $allApplicants->where('status', 'Wawancara')->count(),
            'diterima' => $allApplicants->where('status', 'Diterima')->count(),
            'ditolak' => $allApplicants->where('status', 'Ditolak')->count(),
            'total' => $allApplicants->count(),
        ];

        $educationCards = EducationPrograms::cards();
        $educationPrograms = EducationPrograms::all();

        return view('admin.education.index', compact(
            'subTab',
            'statusFilter',
            'filteredApplicants',
            'stats',
            'educationCards',
            'educationPrograms'
        ));
    }

    public function storeApplicant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'origin' => ['required', 'string', 'max:150'],
            'program' => ['required', 'string', 'max:120', Rule::in(EducationPrograms::all())],
            'batch' => ['nullable', 'string', 'max:80'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],
        ]);

        EduApplicant::create([
            ...$data,
            'batch' => filled($data['batch'] ?? null) ? $data['batch'] : 'Belum ditentukan',
            'status' => 'Baru',
            'applied_date_label' => now()->translatedFormat('d M Y'),
        ]);

        ActivityLog::record("Mencatat pendaftar manual \"{$data['name']}\"", 'Edukasi');

        return back()->with('toast_success', 'Pendaftar baru berhasil ditambahkan ke daftar seleksi.');
    }

    public function updateApplicantStatus(Request $request, EduApplicant $applicant): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Baru,Wawancara,Diterima,Ditolak'],
        ]);

        $applicant->update(['status' => $data['status']]);
        ActivityLog::record("Mengubah status pelamar \"{$applicant->name}\" menjadi {$data['status']}", 'Edukasi');

        return back()->with('toast_success', "Status pendaftar \"{$applicant->name}\" diperbarui menjadi {$data['status']}.");
    }

    public function updatePrograms(Request $request): RedirectResponse
    {
        $programsInput = $request->input('programs');
        $legacyFormat = is_array($programsInput)
            && ($programsInput === [] || is_string(reset($programsInput)));

        $rules = [
            'programs' => ['required', 'array', 'min:1', 'max:30'],
        ];
        if ($legacyFormat) {
            $rules['programs.*'] = ['required', 'string', 'max:120', 'distinct'];
        } else {
            $rules['programs.*.title'] = ['required', 'string', 'max:120'];
            $rules['programs.*.description'] = ['required', 'string', 'max:5000'];
            $rules['programs.*.image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'];
            $rules['programs.*.remove_image'] = ['sometimes', 'boolean'];
            $rules['programs.*.button_url'] = [
                'nullable',
                'string',
                'max:2048',
                function ($attribute, $value, $fail) {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    $isWebUrl = filter_var($value, FILTER_VALIDATE_URL)
                        && in_array($scheme, ['http', 'https'], true);
                    $isInternalUrl = (
                        str_starts_with($value, '/')
                        && ! str_starts_with($value, '//')
                        && ! str_contains($value, '\\')
                    ) || str_starts_with($value, '#');

                    if (! $isWebUrl && ! $isInternalUrl) {
                        $fail('URL harus berupa tautan HTTP/HTTPS atau alamat internal seperti /kontak atau #bagian.');
                    }
                },
            ];
        }

        $data = $request->validate($rules);

        $titles = $legacyFormat
            ? array_map('trim', $data['programs'])
            : array_map(fn (array $card) => trim($card['title']), $data['programs']);
        if (in_array('', $titles, true) || count(array_unique($titles)) !== count($titles)) {
            return back()->withErrors([
                'programs' => 'Judul kartu tidak boleh kosong atau duplikat.',
            ])->withInput();
        }

        $existingCards = EducationPrograms::cards();
        $oldImagePaths = array_filter(array_column($existingCards, 'image_path'));
        $storedImagePaths = [];
        $cards = [];

        foreach ($data['programs'] as $index => $program) {
            if ($legacyFormat) {
                $title = trim($program);
                $existingCard = collect($existingCards)->firstWhere('title', $title);
                $description = '';
                $imagePath = $existingCard['image_path'] ?? null;
                $buttonUrl = $existingCard['button_url'] ?? null;
            } else {
                $title = trim($program['title']);
                $description = trim($program['description']);
                $buttonUrl = filled(trim($program['button_url'] ?? ''))
                    ? trim($program['button_url'])
                    : null;
                $existingCard = $existingCards[$index] ?? null;
                $imagePath = $request->boolean("programs.{$index}.remove_image")
                    ? null
                    : ($existingCard['image_path'] ?? null);

                if ($request->hasFile("programs.{$index}.image")) {
                    $imagePath = $request->file("programs.{$index}.image")->store('education/programs', 'public');
                    if (! $imagePath) {
                        Storage::disk('public')->delete($storedImagePaths);

                        return back()->withErrors([
                            'programs' => 'Gambar kartu gagal disimpan. Silakan coba lagi.',
                        ])->withInput();
                    }
                    $storedImagePaths[] = $imagePath;
                }
            }

            $cards[] = [
                'title' => $title,
                'description' => $description,
                'image_path' => $imagePath,
                'button_url' => $buttonUrl,
            ];
        }

        EducationPrograms::replace($cards);
        $newImagePaths = array_filter(array_column($cards, 'image_path'));
        $removedImagePaths = array_filter(
            array_diff($oldImagePaths, $newImagePaths),
            fn (string $path) => str_starts_with($path, 'education/programs/')
        );
        if ($removedImagePaths) {
            Storage::disk('public')->delete($removedImagePaths);
        }

        ActivityLog::record('Memperbarui kartu program edukasi', 'Edukasi');

        return redirect()->route('admin.education.index', ['tab' => 'cards'])
            ->with('toast_success', 'Kartu program edukasi berhasil diperbarui.');
    }
}
