<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceDefaults([
            'attendance_activity_very_active_min' => [80, 65],
            'attendance_activity_active_min' => [60, 50],
            'attendance_activity_less_active_min' => [40, 35],
        ]);
    }

    public function down(): void
    {
        $this->replaceDefaults([
            'attendance_activity_very_active_min' => [65, 80],
            'attendance_activity_active_min' => [50, 60],
            'attendance_activity_less_active_min' => [35, 40],
        ]);
    }

    /**
     * @param  array<string, array{int, int}>  $values  Old and new defaults.
     */
    private function replaceDefaults(array $values): void
    {
        foreach ($values as $key => [$oldValue, $newValue]) {
            DB::table('site_settings')
                ->where('setting_key', $key)
                ->where('setting_value', json_encode([$oldValue]))
                ->update(['setting_value' => json_encode([$newValue])]);
        }
    }
};
