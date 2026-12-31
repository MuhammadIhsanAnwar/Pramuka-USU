<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\Gallery;
use App\Models\HeregistrationCampaign;
use App\Models\HeregistrationSubmission;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Models\PresensiRecord;
use App\Models\PresensiSession;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserDeletionPreservesHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_compatibility_migration_adds_missing_user_soft_delete_column(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropSoftDeletes();
        });

        $migration = require base_path('database/migrations/2026_12_31_000013_add_deleted_at_to_users_table.php');
        $migration->up();
        $migration->up();

        $this->assertTrue(Schema::hasColumn('users', 'deleted_at'));
    }

    public function test_deactivating_or_deleting_a_user_preserves_related_records_and_attribution(): void
    {
        $user = User::factory()->create();

        $agenda = EventAgenda::query()->create([
            'name' => 'Kegiatan Uji',
            'slug' => 'kegiatan-uji',
            'location' => 'Lapangan USU',
            'starts_at' => now()->addDay(),
            'created_by' => $user->id,
        ]);
        $attendance = Attendance::query()->create([
            'user_id' => $user->id,
            'event_agenda_id' => $agenda->id,
            'scanned_at' => now(),
            'status' => 'hadir',
        ]);

        $presensiSession = PresensiSession::query()->create([
            'event_agenda_id' => $agenda->id,
            'name' => 'Sesi Uji',
            'created_by' => $user->id,
        ]);
        $presensiRecord = PresensiRecord::query()->create([
            'presensi_session_id' => $presensiSession->id,
            'user_id' => $user->id,
            'scanned_at' => now(),
        ]);

        $category = NewsCategory::query()->create([
            'name' => 'Kegiatan',
            'slug' => 'kegiatan',
            'description' => 'Berita kegiatan',
            'is_active' => true,
        ]);
        $newsPost = NewsPost::query()->create([
            'news_category_id' => $category->id,
            'author_id' => $user->id,
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'content' => 'Konten berita uji.',
        ]);
        $gallery = Gallery::query()->create([
            'title' => 'Galeri Uji',
            'image_path' => 'gallery/uji.jpg',
            'uploaded_by' => $user->id,
        ]);

        $user->addresses()->create(['address_type' => 'residence', 'city' => 'Medan']);
        $user->guardians()->create(['guardian_type' => 'father', 'name' => 'Wali Uji']);

        $campaign = HeregistrationCampaign::query()->create([
            'name' => 'Heregistrasi Uji',
            'opens_at' => now()->subDay(),
            'deadline_at' => now()->addDay(),
            'target_all' => false,
            'created_by' => $user->id,
        ]);
        $campaign->targetUsers()->attach($user);
        $submission = HeregistrationSubmission::query()->create([
            'campaign_id' => $campaign->id,
            'user_id' => $user->id,
            'submitted_at' => now(),
        ]);

        $user->forceFill(['is_active' => false])->save();

        $this->assertDatabaseHas('attendances', ['id' => $attendance->id, 'user_id' => $user->id]);
        $this->assertDatabaseHas('presensi_records', ['id' => $presensiRecord->id, 'user_id' => $user->id]);
        $this->assertDatabaseHas('news_posts', ['id' => $newsPost->id, 'author_id' => $user->id]);
        $this->assertDatabaseHas('event_agendas', ['id' => $agenda->id, 'created_by' => $user->id]);
        $this->assertDatabaseHas('galleries', ['id' => $gallery->id, 'uploaded_by' => $user->id]);

        $user->delete();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
        $this->assertNull(User::query()->find($user->id));
        $this->assertTrue(User::withTrashed()->findOrFail($user->id)->trashed());
        $this->assertDatabaseHas('user_addresses', ['user_id' => $user->id, 'city' => 'Medan']);
        $this->assertDatabaseHas('user_guardians', ['user_id' => $user->id, 'name' => 'Wali Uji']);
        $this->assertDatabaseHas('heregistration_submissions', ['id' => $submission->id, 'user_id' => $user->id]);
        $this->assertDatabaseHas('heregistration_campaign_user', ['user_id' => $user->id, 'campaign_id' => $campaign->id]);

        $this->assertSame($user->id, $attendance->fresh()->user->id);
        $this->assertSame($user->id, $presensiRecord->fresh()->user->id);
        $this->assertSame($user->id, $newsPost->fresh()->author->id);
        $this->assertSame($user->id, $agenda->fresh()->creator->id);
        $this->assertSame($user->id, $gallery->fresh()->uploader->id);
        $this->assertSame($user->id, $presensiSession->fresh()->creator->id);
        $this->assertSame($user->id, $submission->fresh()->user->id);
        $this->assertSame($user->id, $campaign->fresh()->creator->id);
        $this->assertSame($user->id, $campaign->fresh()->targetUsers()->first()->id);
    }
}
