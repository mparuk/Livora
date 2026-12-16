<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Lease;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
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
            'lease_id' => Lease::factory(),
            'invoice_number' => sprintf('LIV-%s-%04d', now()->format('Ym'), fake()->unique()->numberBetween(1, 9999)),
            'period' => now()->startOfMonth(),
            'amount' => 1200000,
            'due_date' => now()->startOfMonth()->addDays(9),
            'status' => 'unpaid',
        ];
    }
}
