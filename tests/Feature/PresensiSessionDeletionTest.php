<?php

namespace Tests\Feature;

use App\Models\EventAgenda;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiSessionDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_session_preserves_attendance_records_and_session_history(): void
    {
        $user = User::factory()->create();
        $agenda = EventAgenda::query()->create([
            'name' => 'Kegiatan Uji',
            'slug' => 'kegiatan-uji',
            'location' => 'Lapangan USU',
            'starts_at' => now()->addDay(),
        ]);
        $session = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->getKey(),
            'name' => 'Sesi Uji',
        ]);
        $record = PresensiRecord::query()->create([
            'presensi_session_id' => $session->getKey(),
            'user_id' => $user->getKey(),
            'status' => 'hadir',
        ]);

        $session->delete();

        $this->assertSoftDeleted('presensi_sessions', ['id' => $session->getKey()]);
        $this->assertDatabaseHas('presensi_records', [
            'id' => $record->getKey(),
            'presensi_session_id' => $session->getKey(),
        ]);
        $this->assertNull(PresensiSession::query()->find($session->getKey()));
        $this->assertTrue(PresensiSession::withTrashed()->findOrFail($session->getKey())->trashed());
        $this->assertTrue($record->fresh()->session->trashed());
    }
}
