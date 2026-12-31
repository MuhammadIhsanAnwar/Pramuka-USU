<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMemberProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_qr_profile_page_provides_a_copy_link_button(): void
    {
        $member = User::factory()->create([
            'name' => 'Anggota QR',
            'uuid' => '123e4567-e89b-12d3-a456-426614174000',
        ]);
        $profileUrl = route('member.show', ['uuid' => $member->uuid]);

        $this->get($profileUrl)
            ->assertOk()
            ->assertSee('Salin Link Profil')
            ->assertSee('data-copy-profile-url="'.$profileUrl.'"', false)
            ->assertSee('navigator.clipboard.writeText', false)
            ->assertSee('document.execCommand', false)
            ->assertSee('Link profil berhasil disalin.', false);
    }
}
