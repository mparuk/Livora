<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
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
            'created_by' => User::factory()->admin(),
            'title' => fake()->sentence(4),
            'content' => fake()->paragraph(),
            'is_pinned' => false,
            'published_at' => now(),
            'expired_at' => null,
        ];
    }
}
