<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\SiteSettingResource\Pages\EditSiteSetting;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AttendanceActivityThresholdSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_threshold_defaults_are_created_for_admin_configuration(): void
    {
        SiteSetting::ensureDefaultSettings();

        $this->assertSame([
            'very_active' => 80,
            'active' => 60,
            'less_active' => 40,
        ], SiteSetting::attendanceActivityThresholds());
    }

    public function test_admin_cannot_save_thresholds_that_make_a_category_unreachable(): void
    {
        SiteSetting::ensureDefaultSettings();
        $page = new class extends EditSiteSetting
        {
            public function mutateFormDataBeforeSaveForTest(array $data): array
            {
                return $this->mutateFormDataBeforeSave($data);
            }
        };

        $this->expectException(ValidationException::class);

        $page->mutateFormDataBeforeSaveForTest([
            'setting_key' => 'attendance_activity_active_min',
            'setting_value' => '90',
        ]);
    }

    public function test_admin_threshold_saves_as_an_integer_array(): void
    {
        SiteSetting::ensureDefaultSettings();
        $page = new class extends EditSiteSetting
        {
            public function mutateFormDataBeforeSaveForTest(array $data): array
            {
                return $this->mutateFormDataBeforeSave($data);
            }
        };

        $result = $page->mutateFormDataBeforeSaveForTest([
            'setting_key' => 'attendance_activity_active_min',
            'setting_value' => '70',
        ]);

        $this->assertSame([70], $result['setting_value']);
    }
}
