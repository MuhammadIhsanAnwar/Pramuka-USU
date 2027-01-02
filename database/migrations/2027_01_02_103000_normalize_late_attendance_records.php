<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('attendances')
            ->where('status', 'terlambat')
            ->update(['status' => 'hadir']);

        DB::table('presensi_records')
            ->where('status', 'terlambat')
            ->update(['status' => 'hadir']);
    }

    public function down(): void
    {
        // Late attendance is intentionally normalized to present and cannot be
        // distinguished from other present records after this migration.
    }
};
