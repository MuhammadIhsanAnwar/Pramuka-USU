<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_member_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recipient_type', 30);
            $table->string('subject', 250);
            $table->longText('body');
            $table->json('recipients');
            $table->json('attachments')->nullable();
            $table->json('stored_files')->nullable();
            $table->unsignedInteger('recipient_count');
            $table->timestamp('sent_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_member_messages');
    }
};
