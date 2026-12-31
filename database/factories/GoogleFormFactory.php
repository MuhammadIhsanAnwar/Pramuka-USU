<?php

namespace Database\Factories;

use App\Models\GoogleForm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GoogleForm>
 */
class GoogleFormFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'google_forms_url' => 'https://docs.google.com/forms/d/e/'.fake()->bothify('????????????????????').'/viewform',
            'starts_at' => now('Asia/Jakarta')->subDay(),
            'ends_at' => now('Asia/Jakarta')->addDay(),
            'is_active' => true,
        ];
    }
}
