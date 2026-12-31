<?php

namespace Tests\Feature;

use App\Filament\User\Pages\EditProfile;
use App\Models\User;
use App\Services\PostalCodeLookupService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PostalCodeLookupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate(['name' => 'User', 'guard_name' => 'web']);
        Filament::setCurrentPanel(Filament::getPanel('user'));
    }

    public function test_it_normalizes_and_caches_api_results(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/10110' => Http::response([
                'data' => [
                    ['id' => 7, 'name' => 'Gambir', 'district' => 'Gambir', 'regency' => 'Kota Administrasi Jakarta Pusat', 'province' => 'DKI Jakarta'],
                    ['id' => 8, 'name' => 'Petojo Utara', 'district' => 'Gambir', 'regency' => 'Kota Administrasi Jakarta Pusat', 'province' => 'DKI Jakarta'],
                ],
            ]),
        ]);

        $service = app(PostalCodeLookupService::class);
        $firstLookup = $service->lookup('10110');
        $secondLookup = $service->lookup('10110');

        $this->assertSame($firstLookup, $secondLookup);
        $this->assertCount(2, $firstLookup);
        $this->assertSame('Gambir', $firstLookup[0]['village']);
        $this->assertSame('Kota Administrasi Jakarta Pusat', $firstLookup[0]['city']);
        Http::assertSentCount(1);
    }

    public function test_it_rejects_postal_codes_that_are_not_five_digits(): void
    {
        Http::fake();

        $this->assertNull(app(PostalCodeLookupService::class)->lookup('1234'));
        $this->assertNull(app(PostalCodeLookupService::class)->lookup('12A45'));
        Http::assertNothingSent();
    }

    public function test_it_returns_an_empty_result_for_an_unknown_postal_code(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/99999' => Http::response(['data' => []]),
        ]);

        $service = app(PostalCodeLookupService::class);

        $this->assertSame([], $service->lookup('99999'));
        $this->assertSame([], $service->lookup('99999'));
        Http::assertSentCount(1);
    }

    public function test_it_handles_api_errors_without_throwing(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/20153' => Http::response([], 503),
        ]);

        $this->assertNull(app(PostalCodeLookupService::class)->lookup('20153'));
    }

    public function test_profile_automatically_fills_a_single_postal_code_match_and_saves_it(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/20153' => Http::response([
                'data' => [[
                    'id' => 15,
                    'name' => 'Merdeka',
                    'district' => 'Medan Baru',
                    'regency' => 'Kota Medan',
                    'province' => 'Sumatera Utara',
                ]],
            ]),
        ]);

        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');

        Livewire::actingAs($user)
            ->test(EditProfile::class)
            ->set('activeProfileTab', 'alamat')
            ->assertSee('<circle cx="11" cy="11" r="7"/>', false)
            ->assertSee('stroke="#fff"', false)
            ->set('data.data.same_as_domisili', true)
            ->set('data.data.domisili_rt', '001')
            ->set('data.data.domisili_rw', '002')
            ->set('data.data.domisili_street', 'Jalan Suka Baru')
            ->set('data.data.domisili_postal_code', '20153')
            ->assertSet('data.data.domisili_village', 'Merdeka')
            ->assertSet('data.data.domisili_district', 'Medan Baru')
            ->assertSet('data.data.domisili_city', 'Kota Medan')
            ->assertSet('data.data.domisili_province', 'Sumatera Utara')
            ->call('saveSection', 'alamat')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $user->getKey(),
            'address_type' => 'residence',
            'postal_code' => '20153',
            'village' => 'Merdeka',
            'district' => 'Medan Baru',
            'city' => 'Kota Medan',
            'province' => 'Sumatera Utara',
        ]);
    }

    public function test_profile_requires_the_postal_code_selection_when_the_code_has_multiple_results(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/10110' => Http::response([
                'data' => [
                    ['id' => 7, 'name' => 'Gambir', 'district' => 'Gambir', 'regency' => 'Kota Administrasi Jakarta Pusat', 'province' => 'DKI Jakarta'],
                    ['id' => 8, 'name' => 'Petojo Utara', 'district' => 'Gambir', 'regency' => 'Kota Administrasi Jakarta Pusat', 'province' => 'DKI Jakarta'],
                ],
            ]),
        ]);

        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');

        Livewire::actingAs($user)
            ->test(EditProfile::class)
            ->set('activeProfileTab', 'alamat')
            ->set('data.data.domisili_postal_code', '10110')
            ->assertSee('Pilih Kelurahan / Desa')
            ->assertSet('postalCodeResults.domisili.0.village', 'Gambir')
            ->set('data.data.domisili_postal_code_village_choice', '8')
            ->assertSet('data.data.domisili_village', 'Petojo Utara')
            ->assertSet('data.data.domisili_province', 'DKI Jakarta');
    }

    public function test_profile_remains_usable_when_the_postal_code_api_fails(): void
    {
        Http::fake([
            'kodepos.api.hizb.or.id/api/v1/postal-codes/20153' => Http::response([], 503),
        ]);

        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('User');

        Livewire::actingAs($user)
            ->test(EditProfile::class)
            ->set('activeProfileTab', 'alamat')
            ->set('data.data.domisili_postal_code', '20153')
            ->assertHasNoErrors()
            ->set('data.data.domisili_village', 'Kelurahan yang diisi manual')
            ->assertSet('data.data.domisili_village', 'Kelurahan yang diisi manual');
    }
}
