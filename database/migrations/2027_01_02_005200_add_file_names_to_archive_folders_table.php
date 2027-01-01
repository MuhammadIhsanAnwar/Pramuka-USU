<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('archive_folders', function (Blueprint $table): void {
            $table->json('file_names')->nullable()->after('files');
        });
    }

    public function down(): void
    {
        Schema::table('archive_folders', function (Blueprint $table): void {
            $table->dropColumn('file_names');
        });
    }
};
