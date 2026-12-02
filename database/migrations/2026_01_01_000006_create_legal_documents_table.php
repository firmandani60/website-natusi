<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('authority');
            $table->string('number');
            $table->text('detail');
            $table->string('issued_date');
            $table->string('file_path')->nullable();
            $table->string('file_size')->default('1.8 MB • PDF');
            $table->boolean('is_verified')->default(true);
            $table->boolean('is_public')->default(true);
            $table->string('stamp_color', 20)->default('blue');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
