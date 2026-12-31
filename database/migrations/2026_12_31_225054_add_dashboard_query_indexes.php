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
        Schema::table('news_posts', function (Blueprint $table): void {
            $table->index(['status', 'published_at'], 'news_posts_status_published_at_index');
        });

        Schema::table('attendances', function (Blueprint $table): void {
            $table->index(['scanned_at', 'status'], 'attendances_scanned_at_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table): void {
            $table->dropIndex('attendances_scanned_at_status_index');
        });

        Schema::table('news_posts', function (Blueprint $table): void {
            $table->dropIndex('news_posts_status_published_at_index');
        });
    }
};
