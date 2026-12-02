<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EduApplicant;
use App\Models\EduStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    public function index(Request $request): View
    {
        $subTab = $request->get('tab', 'applicants');
        $statusFilter = $request->get('status', 'Semua');

        $allApplicants = EduApplicant::latest()->get();
        $filteredApplicants = $statusFilter === 'Semua'
            ? $allApplicants
            : $allApplicants->where('status', $statusFilter)->values();

        $stats = [
            'baru' => $allApplicants->where('status', 'Baru')->count(),
            'wawancara' => $allApplicants->where('status', 'Wawancara')->count(),
            'diterima' => $allApplicants->where('status', 'Diterima')->count(),
            'total' => $allApplicants->count(),
        ];

        $steps = EduStep::orderBy('step')->get();

        return view('admin.education.index', compact(
            'subTab',
            'statusFilter',
            'filteredApplicants',
            'stats',
            'steps'
        ));
    }

    public function storeApplicant(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'origin' => ['required', 'string', 'max:180'],
            'program' => ['required', 'string', 'max:120'],
            'portfolio_url' => ['nullable', 'string', 'max:255'],
        ]);

        EduApplicant::create([
            ...$data,
            'batch' => 'Batch 14',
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
        $data = $request->validate([
            'steps' => ['required', 'array'],
            'steps.*.id' => ['required', 'exists:edu_steps,id'],
            'steps.*.title' => ['required', 'string', 'max:180'],
            'steps.*.duration' => ['required', 'string', 'max:80'],
            'steps.*.description' => ['required', 'string'],
        ]);

        foreach ($data['steps'] as $stepData) {
            EduStep::where('id', $stepData['id'])->update([
                'title' => $stepData['title'],
                'duration' => $stepData['duration'],
                'description' => $stepData['description'],
            ]);
        }

        ActivityLog::record('Memperbarui 4 tahapan kurikulum Edukasi Dijamin Kerja', 'Edukasi');

        return redirect()->route('admin.education.index', ['tab' => 'curriculum'])
            ->with('toast_success', 'Kurikulum 4 tahap program Edukasi berhasil disimpan!');
    }
}
