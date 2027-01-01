<?php

namespace Tests\Feature;

use App\Enums\UserKind;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttendanceScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_attendance_from_gps_modal(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik,
        ]);
        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan GPS',
            'location' => 'Sekretariat',
            'description' => 'Presensi melalui GPS',
            'starts_at' => now()->addHour(),
            'ends_at' => now()->addHours(2),
            'status' => 'published',
            'latitude' => 3.5617,
            'longitude' => 98.6561,
            'radius' => 500,
        ]);

        $this->actingAs($user)
            ->postJson(route('user.presensi.gps'), [
                'event_agenda_id' => $agenda->id,
                'latitude' => 3.5617,
                'longitude' => 98.6561,
                'photo' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'Hadir');

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'event_agenda_id' => $agenda->id,
            'status' => 'hadir',
        ]);

        $attendance = Attendance::query()
            ->where('user_id', $user->id)
            ->where('event_agenda_id', $agenda->id)
            ->firstOrFail();
        Storage::disk('public_storage')->assertExists($attendance->photo_path);
    }

    public function test_qr_scan_page_and_submit_creates_attendance_record(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create();

        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan Rutin',
            'location' => 'Sekretariat',
            'description' => 'Latihan mingguan',
            'starts_at' => now()->addDay(),
            'status' => 'published',
            'latitude' => -6.2000000,
            'longitude' => 106.8166667,
            'radius' => 500,
            'qr_token' => (string) Str::uuid(),
        ]);

        $scanUrl = URL::temporarySignedRoute(
            'attendance.scan',
            now()->addHours(6),
            [
                'eventAgenda' => $agenda->slug,
                'token' => $agenda->qr_token,
            ],
            false,
        );

        $response = $this->actingAs($user)->get($scanUrl);

        $response->assertStatus(200);
        $response->assertViewIs('presensi.scan');
        $response->assertSee('Foto Bukti');
        $response->assertSee('Lokasi Presensi');
        $response->assertSee('OpenStreetMap');
        $response->assertSee('presensi-location-map.js');

        $submitUrl = URL::temporarySignedRoute(
            'attendance.submit',
            now()->addHours(6),
            [
                'eventAgenda' => $agenda->slug,
                'token' => $agenda->qr_token,
            ],
            false,
        );

        $postResponse = $this->actingAs($user)
            ->post($submitUrl, [
                'photo' => UploadedFile::fake()->image('presensi.jpg'),
                'latitude' => $agenda->latitude,
                'longitude' => $agenda->longitude,
                'notes' => 'Presensi ujicoba dengan foto',
            ]);

        $postResponse->assertRedirect(route('agenda.index'));
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'event_agenda_id' => $agenda->id,
            'status' => 'hadir',
            'method' => 'qr',
        ]);

        $attendance = Attendance::query()->where('user_id', $user->id)->where('event_agenda_id', $agenda->id)->first();
        $this->assertNotNull($attendance);
        $this->assertNotNull($attendance->photo_path);
        $this->assertStringStartsWith('bukti_presensi/latihan-rutin/', $attendance->photo_path);
        $this->assertTrue(Storage::disk('public_storage')->exists($attendance->photo_path));
        $this->assertEquals('hadir', $attendance->status);
    }

    public function test_qr_scan_marks_late_if_started_more_than_15_minutes_ago(): void
    {
        Storage::fake('public_storage');

        $user = User::factory()->create();

        $agenda = EventAgenda::query()->create([
            'name' => 'Latihan Terlambat',
            'location' => 'Sekretariat',
            'description' => 'Latihan mingguan',
            'starts_at' => now()->subMinutes(20),
            'status' => 'published',
            'latitude' => -6.2000000,
            'longitude' => 106.8166667,
            'radius' => 500,
            'qr_token' => (string) Str::uuid(),
        ]);

        $submitUrl = URL::temporarySignedRoute(
            'attendance.submit',
            now()->addHours(6),
            [
                'eventAgenda' => $agenda->slug,
                'token' => $agenda->qr_token,
            ],
            false,
        );

        $postResponse = $this->actingAs($user)
            ->post($submitUrl, [
                'photo' => UploadedFile::fake()->image('presensi.jpg'),
                'latitude' => $agenda->latitude,
                'longitude' => $agenda->longitude,
                'notes' => 'Presensi terlambat',
            ]);

        $postResponse->assertRedirect(route('agenda.index'));
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'event_agenda_id' => $agenda->id,
            'status' => 'terlambat',
            'method' => 'qr',
        ]);
    }

    public function test_uploaded_attendance_photos_are_grouped_by_agenda_name(): void
    {
        Storage::fake('public_storage');

        $firstAgenda = $this->createAgenda('Latihan Rutin');
        $secondAgenda = $this->createAgenda('Pelantikan Gudep');
        $attendances = [];

        foreach ([
            [User::factory()->create(), $firstAgenda],
            [User::factory()->create(), $firstAgenda],
            [User::factory()->create(), $secondAgenda],
        ] as [$user, $agenda]) {
            $submitUrl = URL::temporarySignedRoute(
                'attendance.submit',
                now()->addHours(6),
                [
                    'eventAgenda' => $agenda->slug,
                    'token' => $agenda->qr_token,
                ],
                false,
            );

            $this->actingAs($user)
                ->post($submitUrl, [
                    'photo' => UploadedFile::fake()->image('bukti.jpg'),
                    'latitude' => $agenda->latitude,
                    'longitude' => $agenda->longitude,
                ])
                ->assertRedirect(route('agenda.index'));

            $attendances[] = Attendance::query()
                ->where('user_id', $user->id)
                ->where('event_agenda_id', $agenda->id)
                ->firstOrFail();
        }

        $this->assertSame(
            dirname($attendances[0]->photo_path),
            dirname($attendances[1]->photo_path),
        );
        $this->assertNotSame(
            dirname($attendances[0]->photo_path),
            dirname($attendances[2]->photo_path),
        );
        $this->assertStringStartsWith('bukti_presensi/latihan-rutin/', $attendances[0]->photo_path);
        $this->assertStringStartsWith('bukti_presensi/pelantikan-gudep/', $attendances[2]->photo_path);
    }

    private function createAgenda(string $name): EventAgenda
    {
        return EventAgenda::query()->create([
            'name' => $name,
            'location' => 'Sekretariat',
            'description' => 'Agenda presensi',
            'starts_at' => now()->addDay(),
            'status' => 'published',
            'latitude' => -6.2000000,
            'longitude' => 106.8166667,
            'radius' => 500,
            'qr_token' => (string) Str::uuid(),
        ]);
    }
}
