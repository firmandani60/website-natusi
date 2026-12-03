<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $seededJobs = [
            ['title' => 'Fullstack Developer', 'department' => 'Engineering', 'type' => 'Full-time', 'location' => 'Hybrid • Jakarta / Remote', 'applicants_count' => 24, 'deadline' => '15 Des 2026'],
            ['title' => 'UI/UX Designer', 'department' => 'Desain Produk', 'type' => 'Full-time', 'location' => 'Onsite • Kantor Pusat', 'applicants_count' => 18, 'deadline' => '10 Des 2026'],
            ['title' => 'Network Engineer', 'department' => 'Infrastruktur', 'type' => 'Full-time', 'location' => 'Onsite & Lapangan', 'applicants_count' => 11, 'deadline' => '20 Des 2026'],
            ['title' => 'IT Support Intern', 'department' => 'Konsultasi & Dukungan', 'type' => 'Magang (6 Bulan)', 'location' => 'Onsite • Kantor Pusat', 'applicants_count' => 39, 'deadline' => '05 Des 2026'],
        ];

        foreach ($seededJobs as $job) {
            DB::table('job_vacancies')
                ->where($job)
                ->where('is_open', true)
                ->delete();
        }
    }

    public function down(): void
    {
        //
    }
};
