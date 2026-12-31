<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('education_level', 50);
            $table->string('nim', 100)->nullable();
            $table->string('kampus')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'education_level']);
        });

        $columns = ['id', 'nim', 'kampus', 'fakultas', 'program_studi'];
        $hasLegacyLevel = Schema::hasColumn('users', 'education_level');

        if ($hasLegacyLevel) {
            $columns[] = 'education_level';
        }

        DB::table('users')
            ->select($columns)
            ->orderBy('id')
            ->chunkById(200, function ($users) use ($hasLegacyLevel): void {
                foreach ($users as $user) {
                    if (collect([$user->nim, $user->kampus, $user->fakultas, $user->program_studi])->every(fn ($value): bool => blank($value))) {
                        continue;
                    }

                    DB::table('user_educations')->insert([
                        'user_id' => $user->id,
                        'education_level' => $this->resolveEducationLevel($user, $hasLegacyLevel),
                        'nim' => $user->nim,
                        'kampus' => $user->kampus,
                        'fakultas' => $user->fakultas,
                        'program_studi' => $user->program_studi,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        DB::table('user_educations')
            ->orderBy('id')
            ->get()
            ->groupBy('user_id')
            ->each(function ($educations, int $userId): void {
                $education = $educations->first();

                DB::table('users')
                    ->where('id', $userId)
                    ->update([
                        'education_level' => $education->education_level,
                        'nim' => $education->nim,
                        'kampus' => $education->kampus,
                        'fakultas' => $education->fakultas,
                        'program_studi' => $education->program_studi,
                    ]);
            });

        Schema::dropIfExists('user_educations');
    }

    private function resolveEducationLevel(object $user, bool $hasLegacyLevel): string
    {
        $legacyLevel = $hasLegacyLevel ? $user->education_level : null;

        if (in_array($legacyLevel, ['Sarjana', 'Magister', 'Doktor', 'Profesi'], true)) {
            return $legacyLevel;
        }

        $program = (string) $user->program_studi;

        if (str_contains(strtolower($program), 'profesi')) {
            return 'Profesi';
        }

        if (preg_match('/(?:^|\\W)(?:s3|doktor)(?:$|\\W)/i', $program) === 1) {
            return 'Doktor';
        }

        if (preg_match('/(?:^|\\W)(?:s2|magister)(?:$|\\W)/i', $program) === 1) {
            return 'Magister';
        }

        return 'Sarjana';
    }
};
