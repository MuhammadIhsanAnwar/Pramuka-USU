<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Filament\Admin\Resources\EventAgendaResource\Pages\CreateEventAgenda;
use App\Filament\Admin\Resources\HeregistrationCampaignResource\Pages\CreateHeregistrationCampaign;
use App\Filament\Admin\Resources\PresensiSessionResource\Pages\CreatePresensiSession;
use App\Models\EventAgenda;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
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
        $recipient = new \stdClass;
        $mail = $notification->toMail($recipient);

        $this->assertSame(['mail'], $notification->via($recipient));
        $this->assertSame('Agenda baru - Pramuka USU', $mail->subject);
        $this->assertContains('Nama: Latihan Mingguan', $mail->introLines);
        $this->assertContains('Lokasi: Sekretariat', $mail->introLines);
        $this->assertSame(route('home'), $mail->actionUrl);
    }

    public function test_admin_can_email_selected_user_group_after_creating_an_agenda(): void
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

        Livewire::test(CreateEventAgenda::class)
            ->fillForm([
                'name' => 'Latihan Mingguan',
                'location' => 'Sekretariat',
                'type' => 'internal',
                'status' => 'published',
                'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'notification_audience' => 'pembina',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($pembina, AdminContentCreated::class);
        Notification::assertNotSentTo($student, AdminContentCreated::class);
    }

    public function test_agenda_creation_does_not_email_users_when_no_audience_is_selected(): void
    {
        Notification::fake();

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

        Notification::assertNothingSent();
    }

    public function test_admin_can_email_selected_users_after_creating_a_presensi_session(): void
    {
        Notification::fake();

        $agenda = EventAgenda::query()->create([
            'name' => 'Kemah Bakti',
            'location' => 'Bumi Perkemahan',
            'starts_at' => now()->addDays(2),
            'status' => 'published',
        ]);
        $recipient = User::factory()->create([
            'jenis_user' => UserKind::Purna->value,
            'is_active' => true,
        ]);
        $unselectedRecipient = User::factory()->create([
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
                'notification_audience' => 'specific',
                'notification_user_ids' => [$recipient->getKey()],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($recipient, AdminContentCreated::class);
        Notification::assertNotSentTo($unselectedRecipient, AdminContentCreated::class);
    }

    public function test_heregistration_email_recipients_can_differ_from_target_students(): void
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

        Livewire::test(CreateHeregistrationCampaign::class)
            ->fillForm([
                'name' => 'Heregistrasi Semester Ganjil',
                'opens_at' => now()->addDay()->format('Y-m-d H:i:s'),
                'deadline_at' => now()->addDays(14)->format('Y-m-d H:i:s'),
                'target_all' => false,
                'target_user_ids' => [$student->getKey()],
                'notification_audience' => 'specific',
                'notification_user_ids' => [$emailRecipient->getKey()],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($emailRecipient, AdminContentCreated::class);
        Notification::assertNotSentTo($otherPembina, AdminContentCreated::class);
        Notification::assertNotSentTo($student, AdminContentCreated::class);
    }
}
