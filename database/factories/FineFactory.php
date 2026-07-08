<?php

namespace Database\Factories;

use App\Models\Fine;
use Illuminate\Database\Eloquent\Factories\Factory;

class FineFactory extends Factory
{
    protected $model = Fine::class;

    public function definition(): array
    {
        return [
            'loan_id' => null,
            'amount' => $this->faker->randomFloat(2, 1000, 20000),
            'status' => $this->faker->randomElement(['pending', 'paid']),
        ];
    }
}
