<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition(): array
    {
        return [
            'member_id' => Member::factory(),
            'book_id' => Book::factory(),
            'borrow_date' => $this->faker->date(),
            'return_date' => $this->faker->optional()->date(),
            'status' => $this->faker->randomElement(['borrowed', 'returned']),
            'fine_amount' => $this->faker->randomFloat(2, 0, 10000),
        ];
    }
}
