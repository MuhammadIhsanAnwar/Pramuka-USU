<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table): void {
                $table->timestamp('scanned_at')->nullable()->change();
                $table->enum('status', ['hadir', 'izin', 'alpha', 'terlambat', 'tidak'])
                    ->default('hadir')
                    ->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('attendances')) {
            Schema::table('attendances', function (Blueprint $table): void {
                $table->timestamp('scanned_at')->useCurrent()->change();
                $table->enum('status', ['hadir', 'izin', 'alpha', 'terlambat'])
                    ->default('hadir')
                    ->change();
            });
        }
    }
};
