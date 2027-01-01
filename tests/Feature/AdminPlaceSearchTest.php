<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPlaceSearchTest extends TestCase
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
    }

    public function test_admin_place_search_returns_openstreetmap_results(): void
    {
        $query = 'Masjid Raya Baiturrahman';
        Cache::forget('osm.place-search.'.hash('sha256', mb_strtolower($query)));
        RateLimiter::clear('nominatim-public-global');

        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([
                [
                    'display_name' => 'Masjid Raya Baiturrahman, Banda Aceh, Indonesia',
                    'lat' => '5.5537',
                    'lon' => '95.3174',
                ],
            ]),
        ]);

        $this->getJson(route('admin.presensi.place-search', ['q' => $query]))
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('results.0.label', 'Masjid Raya Baiturrahman, Banda Aceh, Indonesia')
            ->assertJsonPath('results.0.latitude', 5.5537)
            ->assertJsonPath('results.0.longitude', 95.3174);

        Http::assertSent(fn (Request $request): bool => str_starts_with(
            $request->url(),
            'https://nominatim.openstreetmap.org/search?',
        ) && $request->hasHeader(
            'User-Agent',
            config('app.name').' place-search ('.config('app.url').')',
        ));
    }

    public function test_presensi_map_search_control_does_not_interfere_with_parent_form(): void
    {
        $html = view('filament.admin.components.presensi-location-picker')->render();

        $this->assertStringContainsString(
            '<div data-place-search-form role="search" style=',
            $html,
        );
        $this->assertStringNotContainsString('<form data-place-search-form', $html);
        $this->assertStringNotContainsString(
            'data-place-search-input type="search" minlength="3"',
            $html,
        );
        $this->assertStringNotContainsString(
            'data-place-search-input type="search" maxlength="160"',
            $html,
        );
        $this->assertStringNotContainsString(
            'data-place-search-input type="search" required',
            $html,
        );
    }
}
