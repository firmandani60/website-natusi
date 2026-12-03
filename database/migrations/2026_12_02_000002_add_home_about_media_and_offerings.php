<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_about_contents', function (Blueprint $table) {
            $table->string('logo_path')->nullable();
            $table->string('hero_background_path')->nullable();
        });

        Schema::create('home_about_offerings', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5)->index();
            $table->string('icon', 40)->default('web');
            $table->string('title', 150);
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_about_offerings');

        Schema::table('home_about_contents', function (Blueprint $table) {
            $table->dropColumn(['logo_path', 'hero_background_path']);
        });
    }
};
