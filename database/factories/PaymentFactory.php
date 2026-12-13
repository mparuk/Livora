<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Invoice;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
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
            'invoice_id' => Invoice::factory(),
            'amount' => 1200000,
            'method' => 'transfer',
            'paid_date' => now()->toDateString(),
            'proof_path' => null,
            'status' => 'pending',
        ];
    }
}
