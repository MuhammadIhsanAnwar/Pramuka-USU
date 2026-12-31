<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $pramukaAdmin = User::query()->firstOrCreate(
            ['email' => 'pramuka@usu.ac.id'],
            [
                'name' => 'Administrator Pramuka USU',
                'password' => Hash::make('webpramukausu1'),
                'jenis_user' => 'admin',
                'is_active' => true,
            ],
        );

        $pramukaAdmin->syncRoles([RoleName::Admin->value]);
    }
}
