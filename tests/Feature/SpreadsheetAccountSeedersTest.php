<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Models\User;
use App\Models\UserEducation;
use App\Models\UserGuardian;
use Database\Seeders\PembinaUsersSeeder;
use Database\Seeders\PesertaDidikUsersSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SpreadsheetAccountSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_spreadsheet_seeders_import_accounts_and_related_data_idempotently(): void
    {
        config(['seeded_accounts.default_password' => 'test-seed-password']);

        (new RolePermissionSeeder)->run();

        $pembinaSeeder = new PembinaUsersSeeder;
        $pesertaDidikSeeder = new PesertaDidikUsersSeeder;
        $pembinaSeeder->run();
        $pesertaDidikSeeder->run();

        $this->assertSame(9, User::query()->where('jenis_user', UserKind::Pembina->value)->count());
        $this->assertSame(39, User::query()->where('jenis_user', UserKind::PesertaDidik->value)->count());
        $this->assertSame(48, User::query()->count());
        $this->assertSame(
            42,
            User::query()->whereNotNull('avatar_path')->count(),
            'Each available profile photo should match its spreadsheet account.',
        );
        $this->assertDatabaseHas('users', [
            'name' => 'Sri Rachma Sharaswaty, A.Md.Par.',
            'avatar_path' => 'foto_profil/sri-rachma-sharasawaty-amdpar.png',
        ]);
        $this->assertDatabaseHas('users', [
            'name' => 'Yulia Pratiwi, S.S.',
            'avatar_path' => 'foto_profil/yulia-pratiwi-ss-gr.png',
        ]);

        $student = User::query()->where('jenis_user', UserKind::PesertaDidik->value)->firstOrFail();
        $this->assertTrue(Hash::check('test-seed-password', $student->password));
        $this->assertTrue($student->hasRole('User'));
        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $student->getKey(),
            'guardian_type' => 'father',
        ]);
        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $student->getKey(),
            'guardian_type' => 'mother',
        ]);
        $this->assertDatabaseHas('user_educations', [
            'user_id' => $student->getKey(),
            'education_level' => 'Sarjana',
        ]);

        $pembinaSeeder->run();
        $pesertaDidikSeeder->run();

        $this->assertSame(48, User::query()->count());
        $this->assertSame(78, UserGuardian::query()->count());
        $this->assertSame(37, UserEducation::query()->count());
    }
}
