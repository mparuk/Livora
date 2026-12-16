<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'user_id' => User::factory(),
            'gender' => fake()->randomElement(['male', 'female']),
            'identity_number' => fake()->numerify('################'),
            'occupation' => fake()->randomElement(['Mahasiswa', 'Karyawan Swasta', 'Freelancer']),
            'origin_address' => fake()->address(),
            'emergency_name' => fake()->name(),
            'emergency_phone' => '08'.fake()->numerify('##########'),
        ];
    }
}
