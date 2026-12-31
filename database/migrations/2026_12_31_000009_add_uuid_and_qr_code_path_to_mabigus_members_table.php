<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mabigus_members', function (Blueprint $table): void {
            $table->uuid('uuid')->nullable()->unique();
            $table->string('qr_code_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mabigus_members', function (Blueprint $table): void {
            $table->dropColumn(['uuid', 'qr_code_path']);
        });
    }
};
