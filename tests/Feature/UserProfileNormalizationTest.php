<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserProfileNormalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_addresses_and_guardians_are_read_from_their_typed_relations(): void
    {
        $user = User::factory()->create();

        $user->addresses()->create([
            'address_type' => 'residence',
            'country' => 'Indonesia',
            'city' => 'Medan',
        ]);
        $user->addresses()->create([
            'address_type' => 'origin',
            'country' => 'Indonesia',
            'city' => 'Kisaran',
        ]);
        $user->guardians()->create([
            'guardian_type' => 'father',
            'name' => 'Budi',
        ]);

        $freshUser = $user->fresh();

        $this->assertSame('Medan', $freshUser->residentialAddress->city);
        $this->assertSame('Kisaran', $freshUser->originAddress->city);
        $this->assertSame('Budi', $freshUser->father->name);
        $this->assertDatabaseCount('user_addresses', 2);
        $this->assertDatabaseCount('user_guardians', 1);
    }

    public function test_user_cannot_have_two_addresses_of_the_same_type(): void
    {
        $user = User::factory()->create();
        $user->addresses()->create(['address_type' => 'residence']);

        $this->expectException(QueryException::class);

        $user->addresses()->create(['address_type' => 'residence']);
    }

    public function test_user_cannot_have_two_guardians_of_the_same_type(): void
    {
        $user = User::factory()->create();
        $user->guardians()->create(['guardian_type' => 'father']);

        $this->expectException(QueryException::class);

        $user->guardians()->create(['guardian_type' => 'father']);
    }

    public function test_migration_preserves_existing_address_and_guardian_data(): void
    {
        $user = User::factory()->create();
        $migration = require database_path('migrations/2026_12_30_024945_normalize_user_addresses_and_guardians.php');

        $migration->down();

        DB::table('users')->where('id', $user->id)->update([
            'domisili_country' => 'Indonesia',
            'domisili_city' => 'Medan',
            'father_name' => 'Budi',
            'father_status' => 'Hidup',
        ]);

        $migration->up();

        $this->assertDatabaseHas('user_addresses', [
            'user_id' => $user->id,
            'address_type' => 'residence',
            'country' => 'Indonesia',
            'city' => 'Medan',
        ]);
        $this->assertDatabaseHas('user_guardians', [
            'user_id' => $user->id,
            'guardian_type' => 'father',
            'name' => 'Budi',
            'status' => 'Hidup',
        ]);
        $this->assertFalse(Schema::hasColumn('users', 'domisili_city'));

        $migration->down();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'domisili_country' => 'Indonesia',
            'domisili_city' => 'Medan',
            'father_name' => 'Budi',
            'father_status' => 'Hidup',
        ]);
    }
}
