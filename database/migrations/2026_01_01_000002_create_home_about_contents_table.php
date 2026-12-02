<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_about_contents', function (Blueprint $table) {
            $table->id();
            $table->string('lang', 5)->unique(); // ID, EN
            $table->string('hero_eyebrow');
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_cta_primary');
            $table->string('hero_cta_secondary');
            $table->string('about_badge')->default('TENTANG KAMI');
            $table->string('about_title');
            $table->text('about_desc');
            $table->string('about_years');
            $table->string('about_projects');
            $table->string('about_clients');
            $table->string('cta_banner_title')->nullable();
            $table->text('cta_banner_subtitle')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_about_contents');
    }
};
