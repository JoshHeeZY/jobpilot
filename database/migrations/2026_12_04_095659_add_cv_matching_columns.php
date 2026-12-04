<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Each user keeps one CV (as plain text) to compare against jobs.
        Schema::table('users', function (Blueprint $table) {
            $table->text('cv_text')->nullable();
        });

        // Each application can store the job description and the last match result.
        Schema::table('applications', function (Blueprint $table) {
            $table->text('job_description')->nullable();
            $table->json('match_result')->nullable();
            $table->timestamp('matched_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['job_description', 'match_result', 'matched_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('cv_text');
        });
    }
};
