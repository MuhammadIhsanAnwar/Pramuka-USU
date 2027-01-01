<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class PresensiSessionLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_scan_page_renders_openstreetmap_and_gps_accuracy_controls(): void
    {
        $user = User::factory()->create(['jenis_user' => UserKind::PesertaDidik]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan Rutin',
            'location' => 'Sekretariat',
            'description' => 'Latihan mingguan',
            'starts_at' => now()->addDay(),
            'status' => 'published',
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->id,
            'name' => 'Presensi Latihan',
            'location' => 'Sekretariat',
            'latitude' => 3.5617,
            'longitude' => 98.6561,
            'radius' => 100,
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addHours(2),
            'status' => 'published',
            'qr_token' => (string) Str::uuid(),
        ]);
        $scanUrl = URL::temporarySignedRoute(
            'presensi.scan',
            now()->addHours(6),
            [
                'presensiSession' => $session->id,
                'token' => $session->qr_token,
            ],
            false,
        );

        $response = $this->actingAs($user)->get($scanUrl);

        $response->assertOk()
            ->assertViewIs('presensi.session-scan')
            ->assertSee('OpenStreetMap')
            ->assertSee('presensi-location-map.js');
    }

    public function test_session_gps_endpoint_rejects_coordinates_outside_geographic_bounds(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('user.presensi.session.gps'), [
                'presensi_session_id' => (string) Str::uuid(),
                'latitude' => 91,
                'longitude' => 0,
            ])
            ->assertUnprocessable()
            ->assertJsonStructure(['success', 'message'])
            ->assertJsonPath('success', false);
    }

    public function test_user_attendance_modal_renders_a_visible_map_and_clear_location_fields(): void
    {
        $this->actingAs(User::factory()->create());

        $html = view('filament.user.partials.presensi-gps-modal', [
            'eventAgenda' => new EventAgenda([
                'name' => 'Latihan Rutin',
                'latitude' => 3.5617,
                'longitude' => 98.6561,
                'radius' => 500,
            ]),
        ])->render();

        $this->assertStringContainsString('data-presensi-map-canvas', $html);
        $this->assertStringContainsString('min-height:16rem;', $html);
        $this->assertStringContainsString('placeholder="Belum diambil"', $html);
    }

    public function test_session_attendance_photos_use_a_folder_named_after_the_session(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create(['jenis_user' => UserKind::PesertaDidik]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan Rutin',
            'location' => 'Sekretariat',
            'description' => 'Latihan mingguan',
            'starts_at' => now()->addDay(),
            'status' => 'published',
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->id,
            'name' => 'Presensi Latihan',
            'location' => 'Sekretariat',
            'latitude' => 3.5617,
            'longitude' => 98.6561,
            'radius' => 100,
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addHours(2),
            'status' => 'published',
            'qr_token' => (string) Str::uuid(),
        ]);
        $submitUrl = URL::temporarySignedRoute(
            'presensi.submit',
            now()->addHours(6),
            [
                'presensiSession' => $session->id,
                'token' => $session->qr_token,
            ],
            false,
        );

        $this->actingAs($user)
            ->post($submitUrl, [
                'photo' => UploadedFile::fake()->image('bukti.jpg'),
                'latitude' => 3.5617,
                'longitude' => 98.6561,
            ])
            ->assertRedirect(route('agenda.index'));

        $record = PresensiRecord::query()
            ->where('user_id', $user->id)
            ->where('presensi_session_id', $session->id)
            ->firstOrFail();

        $this->assertStringStartsWith('bukti_presensi/presensi-latihan/', $record->photo_path);
        Storage::disk('public_storage')->assertExists($record->photo_path);
    }
}
