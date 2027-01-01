<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Admin\Resources\PresensiSessionResource\Pages\CreatePresensiSession;
use App\Filament\User\Pages\AgendaPage;
use App\Models\EventAgenda;
use App\Models\User;
use App\Services\PresensiSessionQrCodeService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PresensiSessionCreationTest extends TestCase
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

    public function test_create_presensi_succeeds_when_an_agenda_with_the_same_name_was_deleted(): void
    {
        $deletedAgenda = EventAgenda::query()->create([
            'name' => 'Tes',
            'location' => 'USU',
            'starts_at' => now()->addDay(),
        ]);
        $deletedAgenda->delete();

        $qrCodeService = Mockery::mock(PresensiSessionQrCodeService::class);
        $qrCodeService->shouldReceive('ensureGenerated')
            ->once()
            ->andReturn('presensi/qr/test.svg');
        $this->app->instance(PresensiSessionQrCodeService::class, $qrCodeService);

        $agendaStartsAt = now()->addDays(2);

        Livewire::test(CreatePresensiSession::class)
            ->fillForm([
                'name' => 'Tes',
                'event_type' => 'internal',
                'target_type' => 'all',
                'location' => 'USU',
                'latitude' => 3.5607424,
                'longitude' => 98.6576557,
                'radius' => 500,
                'agenda_starts_at' => $agendaStartsAt->format('Y-m-d H:i:s'),
                'agenda_ends_at' => $agendaStartsAt->copy()->addDays(2)->format('Y-m-d H:i:s'),
                'starts_at' => $agendaStartsAt->copy()->addHours(1)->format('Y-m-d H:i:s'),
                'ends_at' => $agendaStartsAt->copy()->addHours(2)->format('Y-m-d H:i:s'),
                'status' => 'published',
            ])
            ->assertSchemaComponentHidden('organizer')
            ->call('create')
            ->assertHasNoFormErrors();

        $newAgenda = EventAgenda::query()
            ->where('id', '!=', $deletedAgenda->getKey())
            ->firstOrFail();

        $this->assertSame('tes-2', $newAgenda->slug);
        $this->assertDatabaseHas('presensi_sessions', [
            'event_agenda_id' => $newAgenda->getKey(),
            'name' => 'Tes',
        ]);
    }

    public function test_external_presensi_saves_organizer_and_shows_it_in_the_agenda(): void
    {
        $qrCodeService = Mockery::mock(PresensiSessionQrCodeService::class);
        $qrCodeService->shouldReceive('ensureGenerated')
            ->once()
            ->andReturn('presensi/qr/test.svg');
        $this->app->instance(PresensiSessionQrCodeService::class, $qrCodeService);

        $agendaStartsAt = now()->addDays(2);

        Livewire::test(CreatePresensiSession::class)
            ->fillForm([
                'name' => 'Kegiatan Eksternal',
                'event_type' => 'external',
                'organizer' => 'Panitia Kegiatan Eksternal',
                'target_type' => 'all',
                'location' => 'USU',
                'latitude' => 3.5607424,
                'longitude' => 98.6576557,
                'radius' => 500,
                'agenda_starts_at' => $agendaStartsAt->format('Y-m-d H:i:s'),
                'agenda_ends_at' => $agendaStartsAt->copy()->addDays(2)->format('Y-m-d H:i:s'),
                'starts_at' => $agendaStartsAt->copy()->addHours(1)->format('Y-m-d H:i:s'),
                'ends_at' => $agendaStartsAt->copy()->addHours(2)->format('Y-m-d H:i:s'),
                'status' => 'published',
            ])
            ->assertSchemaComponentVisible('organizer')
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('event_agendas', [
            'name' => 'Kegiatan Eksternal',
            'type' => 'external',
            'organizer' => 'Panitia Kegiatan Eksternal',
        ]);

        Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole(RoleName::User->value);
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('user'));

        Livewire::test(AgendaPage::class)
            ->assertSee('Panitia Kegiatan Eksternal');
    }
}
