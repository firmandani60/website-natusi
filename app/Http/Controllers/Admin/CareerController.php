<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareerController extends Controller
{
    public function index(): View
    {
        $jobs = JobVacancy::latest()->get();
        $openCount = $jobs->where('is_open', true)->count();
        $totalApplicants = $jobs->sum('applicants_count');

        return view('admin.careers.index', compact('jobs', 'openCount', 'totalApplicants'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'deadline' => ['required', 'string', 'max:80'],
        ]);

        $job = JobVacancy::create([
            ...$data,
            'applicants_count' => 0,
            'is_open' => true,
        ]);

        ActivityLog::record("Menerbitkan lowongan baru \"{$job->title}\"", 'Karier');

        return back()->with('toast_success', "Lowongan \"{$job->title}\" berhasil diterbitkan!");
    }

    public function update(Request $request, JobVacancy $job): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'deadline' => ['required', 'string', 'max:80'],
        ]);

        $job->update($data);

        return back()->with('toast_success', "Lowongan \"{$job->title}\" berhasil diperbarui.");
    }

    public function toggle(JobVacancy $job): RedirectResponse
    {
        $job->update(['is_open' => !$job->is_open]);
        $verb = $job->is_open ? 'Membuka' : 'Menutup';
        ActivityLog::record("{$verb} lowongan \"{$job->title}\"", 'Karier');

        return back()->with('toast_info', "Lowongan \"{$job->title}\" kini " . ($job->is_open ? 'Dibuka.' : 'Ditutup.'));
    }

    public function destroy(JobVacancy $job): RedirectResponse
    {
        $title = $job->title;
        $job->delete();
        ActivityLog::record("Menghapus lowongan \"{$title}\"", 'Hapus');

        return back()->with('toast_info', "Lowongan \"{$title}\" berhasil dihapus.");
    }
}
