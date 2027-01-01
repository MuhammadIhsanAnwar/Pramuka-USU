<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\EventAgendaResource\Pages\CreateEventAgenda;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages\CreateHeregistrationCampaign;
use App\Filament\Admin\Resources\NewsPostResource\Pages\CreateNewsPost;
use App\Filament\Admin\Resources\PresensiSessionResource\Pages\CreatePresensiSession;
use App\Models\EventAgenda;
use App\Models\NewsCategory;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use App\Services\EmailNotificationService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminCreationEmailNotificationsTest extends TestCase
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

    public function test_created_content_notification_contains_a_mail_summary_and_site_link(): void
    {
        $notification = new AdminContentCreated('Agenda', 'Latihan Mingguan', [
            'Lokasi: Sekretariat',
        ]);
        $recipient = User::factory()->make(['email' => 'member@example.test']);
        $mail = $notification->toMail($recipient);

        $this->assertSame(['database', 'mail'], $notification->via($recipient));
        $this->assertSame('Agenda baru - Pramuka USU', $mail->subject);
        $this->assertContains('Nama: Latihan Mingguan', $mail->introLines);
        $this->assertContains('Lokasi: Sekretariat', $mail->introLines);
        $this->assertSame(route('home'), $mail->actionUrl);
        $this->assertSame('Latihan Mingguan', $notification->toArray($recipient)['body']);
    }

    public function test_member_notifications_are_saved_for_the_bell_and_have_a_mail_channel(): void
    {
        Mail::fake();
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);

        app(EmailNotificationService::class)->notifyMembers(
            'Agenda',
            'Latihan Mingguan',
            ['Lokasi: Sekretariat'],
            route('agenda.index'),
        );

        $this->assertDatabaseCount('notifications', 2);
        $this->assertSame('Latihan Mingguan', $student->notifications()->firstOrFail()->data['body']);
        $this->assertSame(route('agenda.index'), $pembina->notifications()->firstOrFail()->data['url']);
        $this->assertSame(['database', 'mail'], (new AdminContentCreated('Agenda', 'Latihan Mingguan'))->via($student));
    }

    public function test_new_agendas_notify_active_students_and_pembina_by_email_and_in_app(): void
    {
        Notification::fake();

        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $inactivePembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => false,
        ]);
        $alumni = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);

        Livewire::test(CreateEventAgenda::class)
            ->fillForm([
                'name' => 'Latihan Mingguan',
                'location' => 'Sekretariat',
                'type' => 'internal',
                'status' => 'published',
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($pembina, AdminContentCreated::class);
        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertNotSentTo($inactivePembina, AdminContentCreated::class);
        Notification::assertNotSentTo($alumni, AdminContentCreated::class);
    }

    public function test_new_news_notifies_active_students_and_pembina(): void
    {
        Notification::fake();
        Storage::fake('public');
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $pembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $category = NewsCategory::query()->create([
            'name' => 'Kegiatan',
            'slug' => 'kegiatan',
            'description' => 'Berita kegiatan',
            'is_active' => true,
        ]);

        Livewire::test(CreateNewsPost::class)
            ->fillForm([
                'news_category_id' => $category->getKey(),
                'title' => 'Berita Latihan Mingguan',
                'status' => 'draft',
                'thumbnail_path' => UploadedFile::fake()->image('latihan.jpg'),
                'excerpt' => 'Latihan anggota.',
                'content' => '<p>Latihan Pramuka mingguan.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertSentTo($pembina, AdminContentCreated::class);
    }

    public function test_presensi_session_create_page_uses_the_short_title(): void
    {
        Livewire::test(CreatePresensiSession::class)
            ->assertSee('Buat Presensi')
            ->assertDontSee('Buat Presensi Session');
    }

    public function test_new_draft_agendas_still_notify_active_members(): void
    {
        Notification::fake();
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);

        Livewire::test(CreateEventAgenda::class)
            ->fillForm([
                'name' => 'Agenda Tanpa Pemberitahuan',
                'location' => 'Sekretariat',
                'type' => 'internal',
                'status' => 'draft',
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($student, AdminContentCreated::class);
    }

    public function test_new_presensi_sessions_notify_active_students_and_pembina(): void
    {
        Notification::fake();

        $agenda = EventAgenda::query()->create([
            'name' => 'Kemah Bakti',
            'location' => 'Bumi Perkemahan',
            'starts_at' => now()->addDays(2),
            'status' => 'published',
        ]);
        $recipient = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $alumni = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);

        Livewire::test(CreatePresensiSession::class)
            ->fillForm([
                'event_agenda_id' => $agenda->getKey(),
                'name' => 'Presensi Kemah Bakti',
                'location' => 'Bumi Perkemahan',
                'latitude' => 3.5617,
                'longitude' => 98.6561,
                'radius' => 250,
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'ends_at' => now()->addDay()->addHours(3)->format('Y-m-d H:i:s'),
                'status' => 'published',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($recipient, AdminContentCreated::class);
        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertNotSentTo($alumni, AdminContentCreated::class);
    }

    public function test_new_heregistration_notifies_members_beyond_its_target_group(): void
    {
        Notification::fake();

        $student = User::factory()->create([
            'jenis_user' => UserKind::PesertaDidik->value,
            'is_active' => true,
        ]);
        $emailRecipient = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $otherPembina = User::factory()->create([
            'jenis_user' => UserKind::Pembina->value,
            'is_active' => true,
        ]);
        $alumni = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);

        Livewire::test(CreateHeregistrationCampaign::class)
            ->fillForm([
                'name' => 'Heregistrasi Semester Ganjil',
                'opens_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'deadline_at' => now()->addDays(14)->format('Y-m-d H:i:s'),
                'target_all' => false,
                'target_user_ids' => [$student->getKey()],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($emailRecipient, AdminContentCreated::class);
        Notification::assertSentTo($otherPembina, AdminContentCreated::class);
        Notification::assertSentTo($student, AdminContentCreated::class);
        Notification::assertNotSentTo($alumni, AdminContentCreated::class);
    }
}
