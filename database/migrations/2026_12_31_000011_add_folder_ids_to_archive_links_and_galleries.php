<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('archive_links', function (Blueprint $table): void {
            $table->foreignUuid('archive_folder_id')
                ->nullable()
                ->constrained('archive_folders')
                ->nullOnDelete();
        });

        Schema::table('galleries', function (Blueprint $table): void {
            $table->foreignUuid('gallery_folder_id')
                ->nullable()
                ->constrained('gallery_folders')
                ->nullOnDelete();
        });

        DB::table('galleries')
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->distinct()
            ->pluck('album')
            ->each(function (string $album): void {
                $folderId = (string) Str::uuid();
                $timestamp = now();

                DB::table('gallery_folders')->insert([
                    'id' => $folderId,
                    'name' => $album,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                DB::table('galleries')
                    ->where('album', $album)
                    ->update(['gallery_folder_id' => $folderId]);
            });
    }

    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table): void {
            $table->dropForeign(['gallery_folder_id']);
            $table->dropColumn('gallery_folder_id');
        });

        Schema::table('archive_links', function (Blueprint $table): void {
            $table->dropForeign(['archive_folder_id']);
            $table->dropColumn('archive_folder_id');
        });
    }
};
