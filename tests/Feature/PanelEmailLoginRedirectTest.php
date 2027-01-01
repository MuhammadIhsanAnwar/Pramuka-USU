<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Notifications\AdminContentCreated;
use App\Notifications\MembershipApplicationDecision;
use App\Notifications\MembershipApplicationReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PanelEmailLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([RoleName::Admin, RoleName::User] as $role) {
            Role::query()->firstOrCreate([
                'name' => $role->value,
                'guard_name' => 'web',
            ]);
        }
    }

    public function test_guest_admin_panel_link_returns_to_the_requested_page_after_login(): void
    {
        $admin = User::factory()->create([
            'is_active' => true,
            'password' => Hash::make('admin-password'),
        ]);
        $admin->assignRole(RoleName::Admin->value);

        $this->get('/admin/membership-applications')
            ->assertRedirect(route('login'));

        $this->assertSame(
            '/admin/membership-applications',
            parse_url(session('url.intended'), PHP_URL_PATH),
        );

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect('/admin/membership-applications');

        $this->get('/admin/membership-applications')->assertOk();
    }

    public function test_user_with_the_wrong_panel_role_is_sent_to_login_without_losing_destination(): void
    {
        $member = User::factory()->create([
            'is_active' => true,
            'password' => Hash::make('member-password'),
        ]);
        $member->assignRole(RoleName::User->value);

        $this->actingAs($member)
            ->get('/admin/membership-applications')
            ->assertRedirect(route('login'));

        $this->assertGuest('web');
        $this->assertSame('/admin/membership-applications', session('url.intended'));
    }

    public function test_panel_notification_email_actions_preserve_their_destinations(): void
    {
        $application = new MembershipApplication([
            'name' => 'Calon Anggota',
            'email' => 'member@example.test',
            'phone' => '08123456789',
            'applicant_type' => MembershipApplication::APPLICANT_USU_STUDENT,
        ]);

        $receivedEmail = (new MembershipApplicationReceived($application))
            ->toMail(new User);
        $decisionEmail = (new MembershipApplicationDecision(
            true,
            'Calon Anggota',
            defaultPassword: 'temporary-password',
            heregistrationDeadline: '31 Januari 2027',
        ))->toMail(User::factory()->make(['email' => 'member@example.test']));

        $this->assertSame(
            route('login.with_intended', ['intended' => url('/admin/membership-applications')]),
            $receivedEmail->actionUrl,
        );
        $this->assertSame(
            route('login.with_intended', ['intended' => url('/user/heregistrasi')]),
            $decisionEmail->actionUrl,
        );

        $contentEmail = (new AdminContentCreated(
            'Jadwal presensi',
            'Latihan Mingguan',
            url: route('filament.user.pages.presensi'),
        ))->toMail(new User);

        $this->assertSame(
            route('login.with_intended', ['intended' => route('filament.user.pages.presensi')]),
            $contentEmail->actionUrl,
        );
    }

    public function test_login_redirect_helper_rejects_external_intended_urls(): void
    {
        $this->get(route('login.with_intended', [
            'intended' => 'https://example.org/admin/membership-applications',
        ]))
            ->assertRedirect(route('login'));

        $this->assertNull(session('url.intended'));
    }
}
