<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'education_level')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('education_level');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'education_level')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('education_level', 50)->nullable()->after('education_status');
            });
        }
    }
};
