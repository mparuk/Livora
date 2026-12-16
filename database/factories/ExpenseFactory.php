<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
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
            'category' => 'other',
            'description' => fake()->sentence(),
            'amount' => 100000,
            'expense_date' => now()->toDateString(),
        ];
    }
}
