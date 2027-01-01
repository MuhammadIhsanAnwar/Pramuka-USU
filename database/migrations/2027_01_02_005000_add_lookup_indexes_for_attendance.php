<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->index(['is_active', 'jenis_user', 'deleted_at'], 'users_active_kind_deleted_index');
        });

        Schema::table('event_agendas', function (Blueprint $table): void {
            $table->index(['status', 'ends_at'], 'event_agendas_status_ends_at_index');
        });

        Schema::table('presensi_sessions', function (Blueprint $table): void {
            $table->index(['target_type', 'status'], 'presensi_sessions_target_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('presensi_sessions', function (Blueprint $table): void {
            $table->dropIndex('presensi_sessions_target_status_index');
        });

        Schema::table('event_agendas', function (Blueprint $table): void {
            $table->dropIndex('event_agendas_status_ends_at_index');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex('users_active_kind_deleted_index');
        });
    }
};
