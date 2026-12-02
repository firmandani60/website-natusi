<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Editor Konten & Portofolio')->after('email');
            $table->string('initials', 4)->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('initials');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'initials', 'is_active', 'last_login_at']);
        });
    }
};
