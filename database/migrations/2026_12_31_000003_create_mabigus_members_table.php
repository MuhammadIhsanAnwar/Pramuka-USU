<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mabigus_members', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('jabatan');
            $table->string('nta', 50);
            $table->string('photo_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mabigus_members');
    }
};
