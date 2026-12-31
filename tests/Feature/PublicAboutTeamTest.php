<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Models\MabigusMember;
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
            ['name' => 'Gudep Unit', 'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137', 'jabatan' => 'Pembina Gudep'],
            ['name' => 'Ambalan Unit', 'satuan' => 'Ambalan Soetan Koemala Pontas', 'jabatan' => 'Pradana'],
            ['name' => 'Racana Unit', 'satuan' => 'Racana Rasuna Said', 'jabatan' => 'Ketua Racana'],
            ['name' => 'Tamu Pramuka', 'satuan' => null, 'jabatan' => 'Tamu', 'jenis_user' => UserKind::Tamu->value],
        ])->map(fn (array $attributes): User => User::factory()->create([
            ...$attributes,
            'avatar_path' => 'profiles/'.str_replace(' ', '-', strtolower($attributes['name'])).'.jpg',
        ]));

        $mabigusMember = MabigusMember::query()->create([
            'name' => 'Pembina Unit',
            'jabatan' => 'Ketua Mabigus',
            'nta' => '08-137-001',
            'photo_path' => 'mabigus/pembina-unit.jpg',
        ]);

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
            ->times(4)
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $response = $this->get(route('about'));

        $response->assertOk()
            ->assertSee('Anggota Pramuka Universitas Sumatera Utara')
            ->assertDontSee('Pilih kategori untuk melihat anggota. Data ditampilkan otomatis dari profil pengguna.')
            ->assertSee('name="about-member-category"', false)
            ->assertSee('Majelis Pembimbing Gugus Depan')
            ->assertSee('Gugus Depan')
            ->assertSee('Ambalan')
            ->assertSee('Racana')
            ->assertSee('Anggota Tamu')
            ->assertSee($mabigusMember->name)
            ->assertSee($mabigusMember->jabatan)
            ->assertSee('NTA: '.$mabigusMember->nta)
            ->assertSee(asset('storage/'.$mabigusMember->photo_path))
            ->assertSee('id="unit-0"', false)
            ->assertSee('id="unit-1"', false)
            ->assertSee('id="unit-2"', false)
            ->assertSee('id="unit-3"', false)
            ->assertSee('id="unit-4"', false)
            ->assertSee('sm:h-40', false)
            ->assertSee('h-24 w-24', false)
            ->assertSee('width: 6rem; height: 6rem; flex: 0 0 6rem;', false)
            ->assertDontSee('Nonaktif Tidak Ditampilkan')
            ->assertDontSee('Satuan Tidak Dikenali');

        preg_match_all('/<details\b[^>]*name="about-member-category"[^>]*>/', $response->getContent(), $categoryDetails);
        $this->assertCount(5, $categoryDetails[0]);

        foreach ($categoryDetails[0] as $categoryDetail) {
            $this->assertFalse((bool) preg_match('/\sopen(?:\s|>)/i', $categoryDetail));
        }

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
        $this->assertTrue(Schema::hasTable('mabigus_members'));
    }

    public function test_ambalan_and_racana_members_are_ordered_by_unit_then_jabatan(): void
    {
        $units = [
            'Racana Rasuna Said' => 'Racana Rasuna',
            'Racana Soetan Koemala Pontas' => 'Racana Soetan',
            'Ambalan Rasuna Said' => 'Ambalan Rasuna',
            'Ambalan Soetan Koemala Pontas' => 'Ambalan Soetan',
        ];
        $positions = [
            'Anggota' => 'Anggota',
            'Bendahara' => 'Bendahara',
            'Kerani' => 'Kerani',
            'Pemangku' => 'Pemangku Adat',
            'Pradana' => 'Pradana',
        ];
        $attributes = [];

        foreach ($units as $satuan => $unitLabel) {
            foreach ($positions as $namePosition => $jabatan) {
                $attributes[] = [
                    'name' => $unitLabel.' '.$namePosition,
                    'satuan' => $satuan,
                    'jabatan' => $jabatan,
                ];
            }
        }

        $members = collect($attributes)
            ->map(fn (array $member): User => User::factory()->create($member));

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->times($members->count())
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $html = $this->get(route('about'))
            ->assertOk()
            ->getContent();

        $expectedOrder = [];

        foreach ([
            'Ambalan Soetan',
            'Ambalan Rasuna',
            'Racana Soetan',
            'Racana Rasuna',
        ] as $unitLabel) {
            foreach ([
                'Pradana',
                'Pemangku',
                'Kerani',
                'Bendahara',
                'Anggota',
            ] as $namePosition) {
                $expectedOrder[] = $unitLabel.' '.$namePosition;
            }
        }

        $previousPosition = -1;

        foreach ($expectedOrder as $name) {
            $position = strpos($html, $name);

            $this->assertNotFalse($position, "Expected member {$name} to be displayed.");
            $this->assertGreaterThan($previousPosition, $position, "Expected member {$name} in the requested order.");
            $previousPosition = $position;
        }
    }
}
