<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Filament\User\Pages\AttendancePage;
use App\Models\Attendance;
use App\Models\EventAgenda;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AttendancePageOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mount_bulk_creates_expired_absence_records_without_duplicates(): void
    {
        Role::query()->firstOrCreate([
            'name' => RoleName::User->value,
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create([
            'is_active' => true,
            'jenis_user' => 'peserta_didik',
        ]);
        $user->assignRole(RoleName::User->value);
        $this->actingAs($user);

        $agendas = collect(range(1, 3))->map(fn (int $number): EventAgenda => EventAgenda::query()->create([
            'name' => 'Expired activity '.$number,
            'slug' => 'expired-activity-'.$number.'-'.uniqid(),
            'location' => 'Sekretariat',
            'starts_at' => now()->subDays($number + 1),
            'ends_at' => now()->subDays($number),
            'status' => 'published',
        ]));

        Filament::setCurrentPanel(Filament::getPanel('user'));

        Livewire::test(AttendancePage::class);

        $this->assertSame(3, Attendance::query()->where('user_id', $user->getKey())->count());
        $this->assertSame(3, Attendance::query()->where('user_id', $user->getKey())->where('status', 'tidak')->count());

        Livewire::test(AttendancePage::class);

        $this->assertSame(3, Attendance::query()->where('user_id', $user->getKey())->count());
        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->getKey(),
            'event_agenda_id' => $agendas->first()->getKey(),
            'method' => 'auto',
            'status' => 'tidak',
        ]);
    }
}
