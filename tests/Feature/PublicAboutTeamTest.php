<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Models\User;
use App\Services\MemberQrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class PublicAboutTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_groups_active_users_by_unit_and_shows_their_profiles_and_qr_codes(): void
    {
        $members = collect([
            ['name' => 'Pembina Unit', 'satuan' => 'Majelis Pembimbing Gugus Depan Gerakan Pramuka Kota Medan 08-137 dan 08-138', 'jabatan' => 'Ketua Mabigus'],
            ['name' => 'Gudep Unit', 'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137', 'jabatan' => 'Pembina Gudep'],
            ['name' => 'Ambalan Unit', 'satuan' => 'Ambalan Soetan Koemala Pontas', 'jabatan' => 'Pradana'],
            ['name' => 'Racana Unit', 'satuan' => 'Racana Rasuna Said', 'jabatan' => 'Ketua Racana'],
            ['name' => 'Tamu Pramuka', 'satuan' => null, 'jabatan' => 'Tamu', 'jenis_user' => UserKind::Tamu->value],
        ])->map(fn (array $attributes): User => User::factory()->create([
            ...$attributes,
            'avatar_path' => 'profiles/'.str_replace(' ', '-', strtolower($attributes['name'])).'.jpg',
        ]));

        User::factory()->create([
            'name' => 'Nonaktif Tidak Ditampilkan',
            'satuan' => 'Racana Rasuna Said',
            'is_active' => false,
        ]);
        User::factory()->create([
            'name' => 'Satuan Tidak Dikenali',
            'satuan' => 'Unit di luar struktur',
        ]);

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->times(5)
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $response = $this->get(route('about'));

        $response->assertOk()
            ->assertSee('Anggota Pramuka Universitas Sumatera Utara')
            ->assertSee('aria-label="Submenu kategori anggota"', false)
            ->assertSee('Majelis Pembimbing Gugus Depan')
            ->assertSee('Gugus Depan')
            ->assertSee('Ambalan')
            ->assertSee('Racana')
            ->assertSee('Anggota Tamu')
            ->assertSee('href="#unit-0"', false)
            ->assertSee('href="#unit-1"', false)
            ->assertSee('href="#unit-2"', false)
            ->assertSee('href="#unit-3"', false)
            ->assertSee('id="unit-0"', false)
            ->assertSee('id="unit-1"', false)
            ->assertSee('id="unit-2"', false)
            ->assertSee('id="unit-3"', false)
            ->assertSee('href="#unit-4"', false)
            ->assertSee('id="unit-4"', false)
            ->assertSee('sm:h-40', false)
            ->assertSee('h-14 w-14', false)
            ->assertDontSee('Nonaktif Tidak Ditampilkan')
            ->assertDontSee('Satuan Tidak Dikenali');

        foreach ($members as $member) {
            $response->assertSee($member->name)
                ->assertSee($member->jabatan)
                ->assertSee(filled($member->satuan) ? $member->satuan : 'Tamu')
                ->assertSee($member->avatar_url)
                ->assertSee($member->qr_code_url);
        }
    }

    public function test_manual_about_team_tables_are_removed_by_migration(): void
    {
        $this->assertFalse(Schema::hasTable('about_members'));
        $this->assertFalse(Schema::hasTable('about_groups'));
    }
}
