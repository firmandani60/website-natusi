<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('home_about_contents')
            ->where('lang', 'ID')
            ->where('cta_banner_subtitle', 'Diskusikan kebutuhan IT Anda bersama tim Natusi. Konsultasi pertama gratis dengan respons cepat dalam 15 menit.')
            ->update([
                'cta_banner_subtitle' => 'Diskusikan kebutuhan IT Anda bersama tim Natusi melalui formulir kontak.',
            ]);
    }

    public function down(): void
    {
        //
    }
};
