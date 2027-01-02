<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table): void {
            $table->index(['user_id', 'scanned_at'], 'attendances_user_scanned_at_idx');
        });

        Schema::table('presensi_records', function (Blueprint $table): void {
            $table->index(['user_id', 'scanned_at'], 'presensi_records_user_scanned_at_idx');
        });

        Schema::table('news_posts', function (Blueprint $table): void {
            $table->index(['author_id', 'created_at'], 'news_posts_author_created_at_idx');
        });

        Schema::table('heregistration_submissions', function (Blueprint $table): void {
            $table->index(['user_id', 'submitted_at'], 'hereg_submissions_user_submitted_at_idx');
        });

        Schema::table('incoming_letters', function (Blueprint $table): void {
            $table->index('letter_date', 'incoming_letters_letter_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incoming_letters', function (Blueprint $table): void {
            $table->dropIndex('incoming_letters_letter_date_idx');
        });

        Schema::table('heregistration_submissions', function (Blueprint $table): void {
            $table->dropIndex('hereg_submissions_user_submitted_at_idx');
        });

        Schema::table('news_posts', function (Blueprint $table): void {
            $table->dropIndex('news_posts_author_created_at_idx');
        });

        Schema::table('presensi_records', function (Blueprint $table): void {
            $table->dropIndex('presensi_records_user_scanned_at_idx');
        });

        Schema::table('attendances', function (Blueprint $table): void {
            $table->dropIndex('attendances_user_scanned_at_idx');
        });
    }
};
