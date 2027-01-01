<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Enums\UserKind;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserNotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_list_notifications_and_mark_one_as_read(): void
    {
        $user = $this->createMember();
        $notification = $this->createNotification($user, 'Agenda baru', 'Latihan rutin');

        $this->actingAs($user)
            ->getJson(route('user.notifications.index'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('notifications.0.title', 'Agenda baru')
            ->assertJsonPath('notifications.0.body', 'Latihan rutin');

        $this->postJson(route('user.notifications.read', ['notification' => $notification->getKey()]))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_member_can_delete_their_own_notification(): void
    {
        $user = $this->createMember();
        $notification = $this->createNotification($user, 'Berita baru', 'Kegiatan Pramuka');

        $this->actingAs($user)
            ->deleteJson(route('user.notifications.destroy', ['notification' => $notification->getKey()]))
            ->assertOk()
            ->assertJsonPath('unread_count', 0);

        $this->assertDatabaseMissing('notifications', ['id' => $notification->getKey()]);
    }

    public function test_member_cannot_change_another_members_notification(): void
    {
        $owner = $this->createMember();
        $otherMember = $this->createMember();
        $notification = $this->createNotification($owner, 'Formulir baru', 'Pendaftaran');

        $this->actingAs($otherMember)
            ->postJson(route('user.notifications.read', ['notification' => $notification->getKey()]))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_panel_user_with_another_user_kind_can_open_their_notifications(): void
    {
        $user = $this->createMember(UserKind::Purna->value);

        $this->actingAs($user)
            ->getJson(route('user.notifications.index'))
            ->assertOk()
            ->assertJsonPath('unread_count', 0)
            ->assertJsonPath('notifications', []);
    }

    private function createMember(string $kind = UserKind::PesertaDidik->value): User
    {
        Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create([
            'jenis_user' => $kind,
            'is_active' => true,
        ]);
        $user->assignRole(RoleName::User->value);

        return $user;
    }

    private function createNotification(User $user, string $title, string $body): mixed
    {
        return $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => AdminContentCreated::class,
            'data' => [
                'title' => $title,
                'body' => $body,
                'details' => [],
                'url' => route('home'),
            ],
        ]);
    }
}
