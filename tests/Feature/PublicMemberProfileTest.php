<?php

namespace Tests\Feature;

use App\Models\MabigusMember;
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

    public function test_mabigus_qr_profile_page_displays_manual_member_details_and_qr(): void
    {
        $member = MabigusMember::query()->create([
            'name' => 'Pembina Mabigus LPK',
            'jabatan' => 'Ketua',
            'nta' => '08-137-001',
            'photo_path' => 'mabigus/pembina.jpg',
        ]);
        $member->forceFill([
            'uuid' => '123e4567-e89b-12d3-a456-426614174001',
            'qr_code_path' => 'qr_profil/pembina-mabigus.svg',
        ])->saveQuietly();
        $profileUrl = route('mabigus.show', ['uuid' => $member->uuid]);

        $this->get($profileUrl)
            ->assertOk()
            ->assertSee('Majelis Pembimbing Gugus Depan dan LPK')
            ->assertSee('style="aspect-ratio: 3 / 4;"', false)
            ->assertSee('max-w-md flex-col overflow-hidden rounded-3xl border border-[#5D4037]/10 bg-[#FFFEF8]', false)
            ->assertSee('object-cover object-top', false)
            ->assertSee($member->name)
            ->assertSee($member->jabatan)
            ->assertSee($member->nta)
            ->assertSee(asset('storage/'.$member->qr_code_path))
            ->assertSee('Salin Link Profil')
            ->assertSee('data-copy-mabigus-profile-url="'.$profileUrl.'"', false)
            ->assertSee('navigator.clipboard.writeText', false)
            ->assertSee('document.execCommand', false)
            ->assertSee('Link profil berhasil disalin.', false);
    }
}
