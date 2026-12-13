<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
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
            'number' => 'X-'.fake()->unique()->numerify('###'),
            'floor' => 1,
            'type' => 'Standar',
            'price' => 1200000,
            'size' => '3x4 m',
            'status' => 'available',
            'description' => fake()->sentence(),
        ];
    }
}
