<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EduApplicant;
use App\Models\EduStep;
use App\Support\EducationPrograms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(Request $request): View
    {
        $subTab = $request->query('tab', 'applicants');
        $subTab = in_array($subTab, ['applicants', 'curriculum', 'programs'], true) ? $subTab : 'applicants';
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

        $steps = EduStep::orderBy('step')->get();
        $educationPrograms = EducationPrograms::all();

        return view('admin.education.index', compact(
            'subTab',
            'statusFilter',
            'filteredApplicants',
            'stats',
            'steps',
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

    public function updateSteps(Request $request): RedirectResponse
    {
        $stepIds = EduStep::orderBy('step')->pluck('id')->all();
        $stepCount = count($stepIds);

        if ($stepCount !== 4) {
            return back()->withErrors([
                'steps' => 'Kurikulum harus memiliki tepat 4 tahap sebelum dapat diperbarui.',
            ]);
        }

        $data = $request->validate([
            'steps' => ['required', 'array', "size:{$stepCount}"],
            'steps.*.id' => ['required', 'integer', 'distinct', Rule::in($stepIds)],
            'steps.*.title' => ['required', 'string', 'max:180'],
            'steps.*.duration' => ['required', 'string', 'max:80'],
            'steps.*.description' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['steps'] as $stepData) {
                EduStep::whereKey($stepData['id'])->update([
                    'title' => $stepData['title'],
                    'duration' => $stepData['duration'],
                    'description' => $stepData['description'],
                ]);
            }
        });

        ActivityLog::record("Memperbarui {$stepCount} tahapan kurikulum program Edukasi", 'Edukasi');

        return redirect()->route('admin.education.index', ['tab' => 'curriculum'])
            ->with('toast_success', "Kurikulum {$stepCount} tahap berhasil disimpan.");
    }

    public function updatePrograms(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'programs' => ['required', 'array', 'min:1', 'max:30'],
            'programs.*' => ['required', 'string', 'max:120', 'distinct'],
        ]);
        $programs = array_values(array_map('trim', $data['programs']));
        if (in_array('', $programs, true) || count(array_unique($programs)) !== count($programs)) {
            return back()->withErrors([
                'programs' => 'Nama program tidak boleh kosong atau duplikat.',
            ])->withInput();
        }

        EducationPrograms::replace($programs);
        ActivityLog::record('Memperbarui daftar program edukasi', 'Edukasi');

        return redirect()->route('admin.education.index', ['tab' => 'programs'])
            ->with('toast_success', 'Daftar program edukasi berhasil diperbarui.');
    }
}
