<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mabigus_members', function (Blueprint $table): void {
            $table->string('photo_path')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('mabigus_members')
            ->whereNull('photo_path')
            ->update(['photo_path' => '']);

        Schema::table('mabigus_members', function (Blueprint $table): void {
            $table->string('photo_path')->nullable(false)->change();
        });
    }
};
