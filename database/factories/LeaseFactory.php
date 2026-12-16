<?php

namespace Database\Factories;

use App\Models\Lease;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Room;
use App\Models\Tenant;

/**
 * @extends Factory<Lease>
 */
class LeaseFactory extends Factory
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
            'tenant_id' => Tenant::factory(),
            'room_id' => Room::factory(),
            'start_date' => now()->subMonths(4)->startOfMonth(),
            'end_date' => null,
            'monthly_price' => 1200000,
            'deposit' => 500000,
            'due_day' => 10,
            'status' => 'active',
        ];
    }
}
