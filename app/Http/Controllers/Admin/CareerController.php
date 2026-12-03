<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CareerController extends Controller
{
    public function index(): View
    {
        $jobs = JobVacancy::withCount('applications')->latest()->get();
        $openCount = $jobs->filter(fn (JobVacancy $job) => $job->is_open
            && $job->deadline_date
            && $job->deadline_date->gte(today()))->count();
        $totalCount = $jobs->count();
        $applicationCount = JobApplication::count();

        return view('admin.careers.index', compact('jobs', 'openCount', 'totalCount', 'applicationCount'));
    }

    public function applications(): View
    {
        $applications = JobApplication::with('job')->latest()->get();

        return view('admin.careers.applications', compact('applications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'department' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'deadline_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $job = JobVacancy::create([
            ...$data,
            'deadline' => $data['deadline_date'],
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
            'deadline_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $job->update([
            ...$data,
            'deadline' => $data['deadline_date'],
        ]);

        return back()->with('toast_success', "Lowongan \"{$job->title}\" berhasil diperbarui.");
    }

    public function toggle(JobVacancy $job): RedirectResponse
    {
        if (! $job->deadline_date || $job->deadline_date->lt(today())) {
            return back()->with('toast_error', 'Atur batas waktu mendatang sebelum membuka lowongan ini.');
        }

        $job->update(['is_open' => ! $job->is_open]);
        $verb = $job->is_open ? 'Membuka' : 'Menutup';
        ActivityLog::record("{$verb} lowongan \"{$job->title}\"", 'Karier');

        return back()->with('toast_info', "Lowongan \"{$job->title}\" kini ".($job->is_open ? 'Dibuka.' : 'Ditutup.'));
    }

    public function destroy(JobVacancy $job): RedirectResponse
    {
        $title = $job->title;
        foreach ($job->applications as $application) {
            Storage::disk('local')->delete($application->resume_path);
        }
        $job->delete();
        ActivityLog::record("Menghapus lowongan \"{$title}\"", 'Hapus');

        return back()->with('toast_info', "Lowongan \"{$title}\" berhasil dihapus.");
    }

    public function updateApplicationStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Baru,Ditinjau,Diterima,Ditolak'],
        ]);

        $application->update($data);
        ActivityLog::record("Memperbarui status lamaran {$application->name} untuk \"{$application->job->title}\"", 'Karier');

        return back()->with('toast_success', 'Status lamaran berhasil diperbarui.');
    }

    public function downloadResume(JobApplication $application): StreamedResponse|RedirectResponse
    {
        if (! Storage::disk('local')->exists($application->resume_path)) {
            return back()->with('toast_error', 'File CV tidak ditemukan.');
        }

        $extension = pathinfo($application->resume_path, PATHINFO_EXTENSION);
        $filename = Str::slug($application->name).'-cv.'.$extension;

        return Storage::disk('local')->download($application->resume_path, $filename);
    }
}
