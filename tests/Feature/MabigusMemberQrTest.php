<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Admin\Resources\MabigusMemberResource;
use App\Filament\Admin\Resources\MabigusMemberResource\Pages\ListMabigusMembers;
use App\Models\MabigusMember;
use App\Models\User;
use App\Services\MemberQrCodeService;
use App\Services\QrCodeService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MabigusMemberQrTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole(RoleName::Admin->value);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_mabigus_qr_generation_uses_the_public_mabigus_profile_route(): void
    {
        $member = MabigusMember::query()->create([
            'name' => 'Pembina Uji',
            'jabatan' => 'Ketua',
            'nta' => '08-137-001',
            'photo_path' => 'mabigus/pembina-uji.jpg',
        ]);

        $generatedUrl = null;
        $generatedPath = null;
        $qrCodeService = Mockery::mock(QrCodeService::class);
        $qrCodeService->shouldReceive('generateSvg')
            ->once()
            ->withArgs(function (string $url, string $path) use (&$generatedUrl, &$generatedPath): bool {
                $generatedUrl = $url;
                $generatedPath = $path;

                return true;
            })
            ->andReturnUsing(static fn (string $url, string $path): string => $path);
        $this->app->instance(QrCodeService::class, $qrCodeService);

        $path = app(MemberQrCodeService::class)->generateFor($member);
        $member->refresh();

        $this->assertNotEmpty($member->uuid);
        $this->assertSame(route('mabigus.show', ['uuid' => $member->uuid]), $generatedUrl);
        $this->assertSame('qr_profil/pembina-uji-'.$member->uuid.'.svg', $generatedPath);
        $this->assertSame($generatedPath, $path);
        $this->assertSame($path, $member->qr_code_path);
    }

    public function test_user_qr_generation_keeps_the_existing_member_profile_route(): void
    {
        $member = User::factory()->create(['name' => 'Anggota Uji']);
        $expectedUrl = route('member.show', ['uuid' => $member->uuid]);
        $expectedPath = 'qr_profil/anggota-uji-'.$member->uuid.'.svg';
        $qrCodeService = Mockery::mock(QrCodeService::class);
        $qrCodeService->shouldReceive('generateSvg')
            ->once()
            ->with($expectedUrl, $expectedPath);
        $this->app->instance(QrCodeService::class, $qrCodeService);

        $path = app(MemberQrCodeService::class)->generateFor($member);

        $this->assertSame($expectedPath, $path);
        $this->assertSame($expectedPath, $member->fresh()->qr_code_path);
    }

    public function test_admin_can_generate_qr_for_mabigus_member_from_the_list(): void
    {
        $member = MabigusMember::query()->create([
            'name' => 'Pembina Uji',
            'jabatan' => 'Ketua',
            'nta' => '08-137-001',
            'photo_path' => 'mabigus/pembina-uji.jpg',
        ]);
        $path = 'qr_profil/pembina-uji.svg';

        $qrCodeService = Mockery::mock(MemberQrCodeService::class);
        $qrCodeService->shouldReceive('generateFor')
            ->once()
            ->withArgs(fn (MabigusMember $record): bool => $record->is($member))
            ->andReturnUsing(static function (MabigusMember $record) use ($path): string {
                $record->forceFill(['qr_code_path' => $path])->saveQuietly();

                return $path;
            });
        $this->app->instance(MemberQrCodeService::class, $qrCodeService);

        Livewire::test(ListMabigusMembers::class)
            ->assertTableColumnExists('qr_code_url')
            ->assertActionExists(TestAction::make('generateQr')->table($member))
            ->assertActionExists(TestAction::make('regenerateQr')->table($member))
            ->callAction(TestAction::make('generateQr')->table($member));

        $this->assertSame($path, $member->fresh()->qr_code_path);
        $this->assertSame('Anggota Mabigus dan LPK', MabigusMemberResource::getPluralModelLabel());
    }
}
