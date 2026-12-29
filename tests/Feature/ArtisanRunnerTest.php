<?php

namespace Tests\Feature;

use App\Filament\Admin\Pages\ArtisanRunner;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArtisanRunnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_artisan_url_redirects_to_the_admin_runner(): void
    {
        $this->get('/artisan')
            ->assertRedirect('/admin/artisan-runner');
    }

    public function test_admin_can_open_the_artisan_runner_page(): void
    {
        Role::query()->create([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $admin = $admin->fresh();
        $this->actingAs($admin, 'web');
        $this->assertTrue($admin->canAccessPanel(Filament::getPanel('admin')));

        $this->get('/admin/artisan-runner')
            ->assertOk()
            ->assertSee('migrate:status')
            ->assertSee('optimize:clear')
            ->assertSee('migrate --force');
    }

    public function test_regular_user_cannot_open_the_admin_artisan_runner_page(): void
    {
        Role::query()->create([
            'name' => 'User',
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create();
        $user->assignRole('User');

        $this->actingAs($user)
            ->get('/admin/artisan-runner')
            ->assertForbidden();
    }

    public function test_admin_can_run_a_predefined_artisan_command_and_view_its_output(): void
    {
        Role::query()->create([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $this->actingAs($admin->fresh(), 'web');
        Filament::setCurrentPanel('admin');

        Livewire::test(ArtisanRunner::class)
            ->call('checkMigrationStatus')
            ->assertSet('lastCommand', 'migrate:status')
            ->assertSet('lastExitCode', 0)
            ->assertSee('migrate:status');
    }
}
