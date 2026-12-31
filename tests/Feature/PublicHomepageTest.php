<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Pramuka USU', false);
        $response->assertSee('id="homepage-loader"', false);
        $response->assertSee('data-loader-network', false);
        $response->assertSee('navigator.connection', false);
    }

    public function test_guest_search_button_is_adjacent_to_login_inside_desktop_navbar(): void
    {
        $html = $this->get('/')
            ->assertOk()
            ->getContent();

        $navigationStart = strpos($html, '<nav class="hidden items-center gap-6');
        $navigationEnd = strpos($html, '</nav>', $navigationStart);
        $loginButton = strpos($html, '>Masuk</a>', $navigationStart);
        $searchButton = strpos($html, 'data-search-open', $navigationStart);

        $this->assertNotFalse($navigationStart);
        $this->assertNotFalse($navigationEnd);
        $this->assertNotFalse($loginButton);
        $this->assertNotFalse($searchButton);
        $this->assertTrue($loginButton < $searchButton && $searchButton < $navigationEnd);
    }

    public function test_authenticated_navbar_profile_photo_uses_portrait_ratio(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('class="h-10 w-[30px] shrink-0 rounded-lg object-cover"', false)
            ->assertSee('class="mx-auto mb-3 h-10 w-[30px] shrink-0 rounded-lg object-cover"', false);
    }
}
