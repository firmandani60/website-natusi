<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->date('deadline_date')->nullable()->after('deadline');
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('email', 150);
            $table->string('phone', 40);
            $table->text('cover_letter')->nullable();
            $table->string('resume_path');
            $table->string('status', 30)->default('Baru');
            $table->timestamps();

            $table->index(['job_vacancy_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');

        Schema::table('job_vacancies', function (Blueprint $table) {
            $table->dropColumn('deadline_date');
        });
    }
};
