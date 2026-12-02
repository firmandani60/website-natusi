<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_messages', function (Blueprint $table) {
            $table->id();
            $table->string('sender');
            $table->string('company');
            $table->string('email');
            $table->string('phone');
            $table->string('service');
            $table->string('source')->default('Halaman Hubungi Kami');
            $table->string('subject');
            $table->text('body');
            $table->enum('status', ['Belum Dibaca', 'Diproses', 'Selesai'])->default('Belum Dibaca');
            $table->timestamps();
        });

        Schema::create('message_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_message_id')->constrained()->cascadeOnDelete();
            $table->string('replied_by');
            $table->enum('channel', ['Email', 'WhatsApp'])->default('Email');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_replies');
        Schema::dropIfExists('consultation_messages');
    }
};
