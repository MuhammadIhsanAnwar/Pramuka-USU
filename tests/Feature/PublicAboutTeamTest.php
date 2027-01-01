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

    public function test_about_page_shows_an_empty_profile_icon_when_a_user_has_no_photo(): void
    {
        $user = User::factory()->create([
            'name' => 'Anggota Tanpa Foto',
            'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137',
            'avatar_path' => null,
        ]);

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->once()
            ->withArgs(fn (User $member): bool => $member->is($user))
            ->andReturnUsing(static function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('aria-label="Foto profil '.$user->name.' belum tersedia"', false)
            ->assertSee('<svg aria-hidden="true" class="h-20 w-20"', false)
            ->assertDontSee('src="'.asset('images/default-avatar.png').'"', false);
    }

    public function test_about_page_groups_active_users_by_unit_and_shows_their_profiles_and_qr_codes(): void
    {
        $members = collect([
            ['name' => 'Gudep Unit', 'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137', 'nta' => '08-137-001', 'jabatan' => 'Pembina Gudep'],
            ['name' => 'Ambalan Unit', 'satuan' => 'Ambalan Soetan Koemala Pontas', 'nta' => '08-137-002', 'jabatan' => 'Pradana'],
            ['name' => 'Racana Unit', 'satuan' => 'Racana Rasuna Said', 'nta' => '08-137-003', 'jabatan' => 'Ketua Racana'],
            ['name' => 'Tamu Pramuka', 'satuan' => null, 'jabatan' => 'Tamu', 'jenis_user' => UserKind::Tamu->value],
            ['name' => 'Tamu Ambalan', 'satuan' => 'Ambalan Soetan Koemala Pontas', 'jabatan' => 'Tamu Ambalan', 'jenis_user' => UserKind::PesertaDidik->value],
            ['name' => 'Calon Racana', 'satuan' => 'Racana Rasuna Said', 'jabatan' => 'Calon Anggota Racana', 'jenis_user' => UserKind::Pembina->value],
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
        $mabigusMember->forceFill(['uuid' => 'mabigus-profile-uuid'])->saveQuietly();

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
            ->times(18)
            ->andReturnUsing(function (User|MabigusMember $member): string {
                $path = $member instanceof MabigusMember
                    ? 'qr_profil/mabigus-'.$member->id.'.svg'
                    : 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $response = $this->get(route('about'));

        $response->assertOk()
            ->assertDontSee('Purna')
            ->assertSee('Anggota Pramuka Universitas Sumatera Utara')
            ->assertDontSee('Pilih kategori untuk melihat anggota. Data ditampilkan otomatis dari profil pengguna.')
            ->assertSee('Majelis Pembimbing Gugus Depan dan LPK')
            ->assertSee('Anggota Mabigus dan LPK')
            ->assertSee('Gugus Depan')
            ->assertSee('Ambalan')
            ->assertSee('Racana')
            ->assertSee('Calon Anggota')
            ->assertSee('grid gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5', false)
            ->assertSee('NTA: 08-137-001')
            ->assertSee('NTA: 08-137-002')
            ->assertSee('NTA: 08-137-003')
            ->assertSee('flex h-full w-full max-w-64 flex-col', false)
            ->assertSee('min-h-8', false)
            ->assertSee('min-h-24', false)
            ->assertSee('mt-auto flex items-center gap-3 border-t border-[#5D4037]/10 pt-3', false)
            ->assertDontSee('<p class="mt-1 text-xs leading-5 text-slate-600">Gugus Depan Gerakan Pramuka Kota Medan 08-137</p>', false)
            ->assertDontSee('<p class="mt-1 text-xs leading-5 text-slate-600">Ambalan Soetan Koemala Pontas</p>', false)
            ->assertDontSee('<p class="mt-1 text-xs leading-5 text-slate-600">Racana Rasuna Said</p>', false)
            ->assertSee($mabigusMember->name)
            ->assertSee($mabigusMember->jabatan)
            ->assertSee('NTA: '.$mabigusMember->nta)
            ->assertSeeInOrder(['Anggota Mabigus dan LPK', '1'])
            ->assertSee(asset('storage/'.$mabigusMember->photo_path))
            ->assertSee(asset('storage/qr_profil/mabigus-'.$mabigusMember->id.'.svg'))
            ->assertSee('href="'.route('mabigus.show', ['uuid' => $mabigusMember->uuid]).'"', false)
            ->assertSee('href="'.route('member.show', ['uuid' => $members[2]->uuid]).'"', false)
            ->assertSee('Buka Profil')
            ->assertSee('aria-label="Kategori anggota"', false)
            ->assertSee('aria-pressed="true"', false)
            ->assertSee('style="aspect-ratio: 3 / 4;"', false)
            ->assertSee('history.pushState', false)
            ->assertSee('data-team-category="Calon Anggota"', false)
            ->assertDontSee('name="about-member-category"', false)
            ->assertDontSee('Nonaktif Tidak Ditampilkan')
            ->assertDontSee('Satuan Tidak Dikenali')
            ->assertDontSee('Tamu Pramuka');

        $this->assertCategoryPanelHidden($response->getContent(), 'Racana');
        $this->assertCategoryPanelHidden($response->getContent(), 'Calon Anggota');
        $this->assertCategoryPanelVisible($response->getContent(), 'Majelis Pembimbing Gugus Depan dan LPK');

        preg_match_all('/<button\b[^>]*data-team-category="[^"]+"[^>]*>/', $response->getContent(), $categoryButtons);
        $this->assertCount(5, $categoryButtons[0]);

        $racanaResponse = $this->get(route('about', ['kategori' => 'Racana']));
        $racanaResponse->assertOk()
            ->assertSee('Racana Unit')
            ->assertSee($members[2]->name)
            ->assertSee($members[2]->avatar_url)
            ->assertSee($members[2]->qr_code_url);

        $this->assertCategoryPanelHidden($racanaResponse->getContent(), 'Majelis Pembimbing Gugus Depan dan LPK');
        $this->assertCategoryPanelHidden($racanaResponse->getContent(), 'Gugus Depan');
        $this->assertCategoryPanelHidden($racanaResponse->getContent(), 'Ambalan');
        $this->assertCategoryPanelHidden($racanaResponse->getContent(), 'Calon Anggota');
        $this->assertCategoryPanelVisible($racanaResponse->getContent(), 'Racana');

        $prospectiveMembersResponse = $this->get(route('about', ['kategori' => 'Calon Anggota']));
        $prospectiveMembersResponse->assertOk()
            ->assertSee('Tamu Ambalan')
            ->assertSee('Calon Racana')
            ->assertDontSee('Tamu Pramuka')
            ->assertSee('Calon Anggota')
            ->assertSee('<p class="min-h-8 text-xs font-semibold uppercase tracking-[0.12em] text-[#5D4037]">Calon Anggota</p>', false);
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
            'Ambalan' => [
                'Anggota' => 'Anggota',
                'Bendahara' => 'Bendahara',
                'Ketua Bidang' => 'Ketua Bidang',
                'Kerani' => 'Kerani',
                'Pemangku' => 'Pemangku Adat',
                'Pradana' => 'Pradana',
            ],
            'Racana' => [
                'Anggota' => 'Anggota',
                'Bendahara' => 'Bendahara',
                'Ketua Bidang' => 'Ketua Bidang',
                'Ketua' => 'Ketua Racana',
                'Pemangku' => 'Pemangku Adat',
                'Sekretaris' => 'Sekretaris',
            ],
        ];
        $attributes = [];

        foreach ($units as $satuan => $unitLabel) {
            $category = str_starts_with($satuan, 'Ambalan') ? 'Ambalan' : 'Racana';

            foreach ($positions[$category] as $namePosition => $jabatan) {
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
            ->times($members->count() * 2)
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        foreach ([
            'Ambalan' => [
                'units' => ['Ambalan Soetan', 'Ambalan Rasuna'],
                'positions' => ['Pradana', 'Pemangku', 'Kerani', 'Bendahara', 'Ketua Bidang', 'Anggota'],
            ],
            'Racana' => [
                'units' => ['Racana Soetan', 'Racana Rasuna'],
                'positions' => ['Ketua', 'Pemangku', 'Sekretaris', 'Bendahara', 'Ketua Bidang', 'Anggota'],
            ],
        ] as $category => $unitLabels) {
            $html = $this->get(route('about', ['kategori' => $category]))
                ->assertOk()
                ->getContent();

            $expectedOrder = [];

            foreach ($unitLabels['units'] as $unitLabel) {
                foreach ($unitLabels['positions'] as $namePosition) {
                    $expectedOrder[] = $unitLabel.' '.$namePosition;
                }
            }

            $previousPosition = -1;

            foreach ($expectedOrder as $name) {
                $position = strpos($html, '>'.$name.'</h5>');

                $this->assertNotFalse($position, "Expected member {$name} to be displayed.");
                $this->assertGreaterThan($previousPosition, $position, "Expected member {$name} in the requested order.");
                $previousPosition = $position;
            }
        }
    }

    public function test_gugus_depan_members_are_ordered_ketua_then_pembina(): void
    {
        collect([
            ['name' => 'Pembina Gudep Urutan', 'jabatan' => 'Pembina Gugus Depan'],
            ['name' => 'Ketua Gudep Urutan', 'jabatan' => 'Ketua Gugus Depan'],
        ])->map(fn (array $attributes): User => User::factory()->create([
            ...$attributes,
            'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137',
        ]));

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->twice()
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $html = $this->get(route('about', ['kategori' => 'Gugus Depan']))
            ->assertOk()
            ->getContent();

        $ketuaPosition = strpos($html, 'Ketua Gudep Urutan');
        $pembinaPosition = strpos($html, 'Pembina Gudep Urutan');

        $this->assertNotFalse($ketuaPosition);
        $this->assertNotFalse($pembinaPosition);
        $this->assertLessThan($pembinaPosition, $ketuaPosition);
    }

    public function test_gugus_depan_members_are_separated_by_unit_and_display_nta(): void
    {
        collect([
            ['name' => 'Anggota Gudep 137', 'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-137', 'nta' => '08-137-001'],
            ['name' => 'Anggota Gudep 138', 'satuan' => 'Gugus Depan Gerakan Pramuka Kota Medan 08-138', 'nta' => '08-138-001'],
        ])->map(fn (array $attributes): User => User::factory()->create($attributes));

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->twice()
            ->andReturnUsing(function (User $member): string {
                $path = 'qr_profil/member-'.$member->id.'.svg';
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $html = $this->get(route('about', ['kategori' => 'Gugus Depan']))
            ->assertOk()
            ->getContent();

        $unit137Position = strpos($html, 'Gugus Depan Gerakan Pramuka Kota Medan 08-137</h4>');
        $member137Position = strpos($html, 'Anggota Gudep 137');
        $unit138Position = strpos($html, 'Gugus Depan Gerakan Pramuka Kota Medan 08-138</h4>');
        $member138Position = strpos($html, 'Anggota Gudep 138');

        $this->assertNotFalse($unit137Position);
        $this->assertNotFalse($member137Position);
        $this->assertNotFalse($unit138Position);
        $this->assertNotFalse($member138Position);
        $this->assertLessThan($member137Position, $unit137Position);
        $this->assertLessThan($unit138Position, $member137Position);
        $this->assertLessThan($member138Position, $unit138Position);
        $this->assertStringContainsString('NTA: 08-137-001', $html);
        $this->assertStringContainsString('NTA: 08-138-001', $html);
    }

    public function test_mabigus_and_lpk_members_are_ordered_by_position(): void
    {
        $members = [
            ['name' => 'Urut Anggota LPK', 'jabatan' => 'Anggota LPK'],
            ['name' => 'Urut Ketua LPK', 'jabatan' => 'Ketua LPK'],
            ['name' => 'Urut Kepala LPK', 'jabatan' => 'Kepala LPK'],
            ['name' => 'Urut Anggota', 'jabatan' => 'Anggota'],
            ['name' => 'Urut Bidang', 'jabatan' => 'Bidang Organisasi'],
            ['name' => 'Urut Bendahara', 'jabatan' => 'Bendahara'],
            ['name' => 'Urut Sekretaris', 'jabatan' => 'Sekretaris'],
            ['name' => 'Urut Wakamabigus', 'jabatan' => 'Wakamabigus'],
            ['name' => 'Urut Ketua Harian', 'jabatan' => 'Ketua Harian'],
            ['name' => 'Urut Kamabigus', 'jabatan' => 'Kamabigus'],
        ];

        foreach ($members as $member) {
            MabigusMember::query()->create([
                ...$member,
                'nta' => '08-137-001',
                'photo_path' => 'mabigus/'.str_replace(' ', '-', strtolower($member['name'])).'.jpg',
            ]);
        }

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->times(count($members))
            ->andReturnUsing(function (MabigusMember $member): string {
                $path = 'qr_profil/mabigus-'.$member->id.'.svg';
                $member->setAttribute('uuid', 'mabigus-profile-'.$member->id);
                $member->setAttribute('qr_code_path', $path);

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        $html = $this->get(route('about'))
            ->assertOk()
            ->getContent();

        $expectedOrder = [
            'Urut Kamabigus',
            'Urut Ketua Harian',
            'Urut Wakamabigus',
            'Urut Sekretaris',
            'Urut Bendahara',
            'Urut Bidang',
            'Urut Anggota',
            'Urut Kepala LPK',
            'Urut Ketua LPK',
            'Urut Anggota LPK',
        ];
        $previousPosition = -1;

        foreach ($expectedOrder as $name) {
            $position = strpos($html, $name);

            $this->assertNotFalse($position, "Expected member {$name} to be displayed.");
            $this->assertGreaterThan($previousPosition, $position, "Expected member {$name} in the requested order.");
            $previousPosition = $position;
        }
    }

    private function assertCategoryPanelHidden(string $html, string $category): void
    {
        $attributes = $this->categoryPanelAttributes($html, $category);
        $this->assertStringContainsString(' hidden ', ' '.$attributes.' ');
    }

    private function assertCategoryPanelVisible(string $html, string $category): void
    {
        $attributes = $this->categoryPanelAttributes($html, $category);
        $this->assertStringNotContainsString(' hidden ', ' '.$attributes.' ');
    }

    private function categoryPanelAttributes(string $html, string $category): string
    {
        $matched = preg_match(
            '/<section data-team-panel="'.preg_quote($category, '/').'"([^>]*)>/',
            $html,
            $matches,
        );

        $this->assertSame(1, $matched, "Expected panel {$category} to be rendered.");

        return $matches[1];
    }
}
