<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_activity_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('membership_stage', 20);
            $table->boolean('is_active');
            $table->timestamp('effective_at')->index();
            $table->timestamps();

            $table->index(['user_id', 'effective_at']);
        });

        DB::table('users')
            ->select(['id', 'jabatan', 'is_active', 'created_at', 'updated_at'])
            ->orderBy('id')
            ->chunkById(500, function ($users): void {
                $history = [];

                foreach ($users as $user) {
                    $createdAt = $user->created_at ?? now()->toDateTimeString();
                    $updatedAt = $user->updated_at ?? $createdAt;
                    $currentlyActive = (bool) $user->is_active;
                    $hasLaterUpdate = $updatedAt > $createdAt;
                    $stage = $this->membershipStage($user->jabatan);

                    $history[] = [
                        'user_id' => $user->id,
                        'membership_stage' => $stage,
                        'is_active' => $currentlyActive || $hasLaterUpdate,
                        'effective_at' => $createdAt,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];

                    if (! $currentlyActive && $hasLaterUpdate) {
                        $history[] = [
                            'user_id' => $user->id,
                            'membership_stage' => $stage,
                            'is_active' => false,
                            'effective_at' => $updatedAt,
                            'created_at' => $updatedAt,
                            'updated_at' => $updatedAt,
                        ];
                    }
                }

                if ($history !== []) {
                    DB::table('user_activity_status_histories')->insert($history);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_activity_status_histories');
    }

    private function membershipStage(?string $position): string
    {
        $position = mb_strtolower((string) $position);

        return str_contains($position, 'calon anggota') || str_contains($position, 'tamu ambalan')
            ? 'candidate'
            : 'member';
    }
};
