<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('edu_applicants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('origin');
            $table->string('program');
            $table->string('batch')->default('Batch 14');
            $table->string('portfolio_url')->nullable();
            $table->enum('status', ['Baru', 'Wawancara', 'Diterima', 'Ditolak'])->default('Baru');
            $table->string('applied_date_label')->nullable();
            $table->timestamps();
        });

        Schema::create('edu_steps', function (Blueprint $table) {
            $table->id();
            $table->string('step', 5); // 01, 02, 03, 04
            $table->string('title');
            $table->string('duration');
            $table->text('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edu_steps');
        Schema::dropIfExists('edu_applicants');
    }
};
