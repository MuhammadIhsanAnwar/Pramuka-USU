<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\Admin\Pages\AttendanceRecap;
use App\Models\EventAgenda;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttendanceRecapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole(RoleName::Admin->value);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_attendance_recap_renders_an_empty_state_and_export_actions(): void
    {
        Livewire::test(AttendanceRecap::class)
            ->assertSee('attendance-recap-table', false)
            ->assertSee('Belum ada kegiatan untuk ditampilkan.')
            ->assertSee('PDF Rekap Presensi')
            ->assertSee('Excel Rekap Presensi');
    }

    public function test_attendance_recap_table_shows_all_summary_columns(): void
    {
        EventAgenda::query()->create([
            'name' => 'Latihan Rutin',
            'location' => 'Sekretariat',
            'starts_at' => now(),
            'status' => 'published',
        ]);

        Livewire::test(AttendanceRecap::class)
            ->assertSee('scope="col"', false)
            ->assertSee('Nama Kegiatan')
            ->assertSee('Tanggal')
            ->assertSee('Total Presensi')
            ->assertSee('Hadir')
            ->assertSee('Terlambat')
            ->assertSee('Izin')
            ->assertSee('Tidak Hadir')
            ->assertSee('Latihan Rutin');
    }
}
