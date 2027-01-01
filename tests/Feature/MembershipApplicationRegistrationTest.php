<?php

namespace Tests\Feature;

use App\Models\MembershipApplication;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MembershipApplicationRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_uses_the_array_cast_admin_email_setting(): void
    {
        Notification::fake();
        SiteSetting::ensureDefaultSettings();

        $adminEmailSetting = SiteSetting::query()
            ->where('setting_key', 'registration_admin_email')
            ->firstOrFail();
        $adminEmailSetting->update(['setting_value' => ['admin@example.test']]);

        $response = $this->post(route('registration.store'), [
            'name' => 'Calon Anggota',
            'email' => 'calon@example.test',
            'email_confirmation' => 'calon@example.test',
            'birth_place' => 'Medan',
            'birth_date' => '2000-01-01',
            'phone' => '08123456789',
            'applicant_type' => MembershipApplication::APPLICANT_USU_STUDENT,
        ]);

        $response->assertRedirect(route('registration.create'))
            ->assertSessionHas('registration_submitted', true);
        $this->assertDatabaseHas('membership_applications', [
            'email' => 'calon@example.test',
            'status' => MembershipApplication::STATUS_PENDING,
        ]);
    }
}
