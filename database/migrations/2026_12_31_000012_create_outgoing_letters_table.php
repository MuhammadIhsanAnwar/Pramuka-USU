<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outgoing_letters', function (Blueprint $table): void {
            $table->id();
            $table->date('issued_at')->index();
            $table->string('letter_type', 40)->index();
            $table->string('number');
            $table->string('classification')->nullable();
            $table->string('attachment')->nullable();
            $table->text('subject')->nullable();
            $table->string('destination')->nullable();
            $table->text('notes')->nullable();
            $table->text('about')->nullable();
            $table->string('file_path');
            $table->string('notification_audience', 30)->default('none');
            $table->json('notification_user_ids')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outgoing_letters');
    }
};
