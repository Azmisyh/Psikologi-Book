<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        $categories = Category::factory()->count(3)->create();
        $books = Book::factory()->count(8)->create();
        $members = Member::factory()->count(6)->create();

        for ($i = 0; $i < 4; $i++) {
            $loan = Loan::factory()->create([
                'member_id' => $members[$i % $members->count()]->id,
                'book_id' => $books[$i % $books->count()]->id,
            ]);
            Fine::factory()->create(['loan_id' => $loan->id, 'amount' => 5000 + ($i * 1000)]);
        }
    }
}
