<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('heregistration_campaigns', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->dateTime('opens_at')->index();
            $table->dateTime('deadline_at')->index();
            $table->boolean('target_all')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('heregistration_campaign_user', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('campaign_id')->constrained('heregistration_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['campaign_id', 'user_id']);
        });

        Schema::create('heregistration_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('campaign_id')->constrained('heregistration_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('submitted_at');
            $table->timestamps();
            $table->unique(['campaign_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heregistration_submissions');
        Schema::dropIfExists('heregistration_campaign_user');
        Schema::dropIfExists('heregistration_campaigns');
    }
};
