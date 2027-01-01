<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Admin\Pages\AttendanceMatrix;
use App\Filament\Admin\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttendanceActivityThresholdSettingsTest extends TestCase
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

    public function test_threshold_defaults_match_the_requested_activity_ranges(): void
    {
        SiteSetting::ensureAttendanceActivityThresholdSettings();

        $this->assertSame([
            'very_active' => 65,
            'active' => 50,
            'less_active' => 35,
        ], SiteSetting::attendanceActivityThresholds());
    }

    public function test_thresholds_are_configured_from_the_attendance_matrix_only(): void
    {
        SiteSetting::ensureAttendanceActivityThresholdSettings();

        Livewire::test(AttendanceMatrix::class)
            ->assertActionExists('attendanceThresholds');

        $this->assertFalse(
            SiteSettingResource::getEloquentQuery()
                ->whereIn('setting_key', array_keys(SiteSetting::ATTENDANCE_ACTIVITY_THRESHOLD_SETTINGS))
                ->exists(),
        );
    }

    public function test_admin_can_update_thresholds_from_the_attendance_matrix(): void
    {
        Livewire::test(AttendanceMatrix::class)
            ->callAction('attendanceThresholds', [
                'very_active' => 75,
                'active' => 55,
                'less_active' => 30,
            ]);

        $this->assertSame([
            'very_active' => 75,
            'active' => 55,
            'less_active' => 30,
        ], SiteSetting::attendanceActivityThresholds());
    }

    public function test_invalid_threshold_order_does_not_replace_saved_values(): void
    {
        SiteSetting::ensureAttendanceActivityThresholdSettings();

        Livewire::test(AttendanceMatrix::class)
            ->callAction('attendanceThresholds', [
                'very_active' => 50,
                'active' => 60,
                'less_active' => 35,
            ]);

        $this->assertSame([
            'very_active' => 65,
            'active' => 50,
            'less_active' => 35,
        ], SiteSetting::attendanceActivityThresholds());
    }
}
