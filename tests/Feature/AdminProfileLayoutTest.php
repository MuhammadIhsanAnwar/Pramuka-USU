<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminProfileLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_profile_page_renders_the_panel_navigation(): void
    {
        Role::query()->firstOrCreate([
            'name' => RoleName::Admin->value,
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole(RoleName::Admin->value);

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->actingAs($admin)
            ->get(route('filament.admin.auth.profile'))
            ->assertOk()
            ->assertSee('fi-sidebar', false)
            ->assertSee('fi-topbar', false);
    }
}
