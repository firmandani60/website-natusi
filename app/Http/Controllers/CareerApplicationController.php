<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CareerApplicationController extends Controller
{
    public function store(Request $request, JobVacancy $job): RedirectResponse
    {
        if (! $job->is_open || ! $job->deadline_date || $job->deadline_date->lt(today())) {
            return redirect()->to(route('home').'#karier')
                ->with('application_error', 'Lowongan ini sudah ditutup atau melewati batas waktu.');
        }

        $validator = Validator::make($request->all(), [
            'application_name' => ['required', 'string', 'max:120'],
            'application_email' => ['required', 'email', 'max:150'],
            'application_phone' => ['required', 'string', 'max:40'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('home', ['apply_job' => $job->id]).'#karier')
                ->withErrors($validator, 'application')
                ->withInput();
        }

        $resumePath = $request->file('resume')->store('job-applications', 'local');
        if (! $resumePath) {
            return redirect()->to(route('home').'#karier')
                ->with('application_error', 'CV gagal disimpan. Silakan coba kembali.');
        }

        $application = $job->applications()->create([
            'name' => $validator->validated()['application_name'],
            'email' => $validator->validated()['application_email'],
            'phone' => $validator->validated()['application_phone'],
            'cover_letter' => $validator->validated()['cover_letter'] ?? null,
            'resume_path' => $resumePath,
        ]);

        AdminNotification::create([
            'type' => 'career_application',
            'title' => 'Lamaran baru dari '.$application->name,
            'description' => 'Posisi: '.$job->title,
            'target_route' => 'admin.careers.applications',
            'is_unread' => true,
        ]);

        return redirect()->to(route('home').'#karier')
            ->with('application_success', 'Lamaran Anda berhasil dikirim. Tim Natusi akan meninjaunya.');
    }
}
