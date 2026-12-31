<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incoming_letters', function (Blueprint $table): void {
            $table->date('received_date')->nullable()->after('letter_date');
            $table->text('follow_up')->nullable()->after('subject');
        });

        DB::table('incoming_letters')
            ->whereNull('received_date')
            ->update(['received_date' => DB::raw('letter_date')]);
    }

    public function down(): void
    {
        Schema::table('incoming_letters', function (Blueprint $table): void {
            $table->dropColumn(['received_date', 'follow_up']);
        });
    }
};
