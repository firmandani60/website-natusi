<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->string('cover_image_path')->nullable();
            $table->longText('project_details')->nullable();
            $table->text('challenge')->nullable();
            $table->longText('solution')->nullable();
            $table->text('complexity')->nullable();
            $table->longText('outcome')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn([
                'cover_image_path',
                'project_details',
                'challenge',
                'solution',
                'complexity',
                'outcome',
            ]);
        });
    }
};
