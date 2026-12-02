<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('client');
            $table->string('project_title');
            $table->string('category', 50); // Software, Infrastruktur, Hardware, Konsultasi
            $table->string('year', 10)->default('2026');
            $table->string('tech');
            $table->text('summary');
            $table->string('accent')->default('from-blue-600 to-indigo-700');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
