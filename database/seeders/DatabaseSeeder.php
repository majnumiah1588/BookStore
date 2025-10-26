<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Insert some manual book data
       // $this->call(BookSeeder::class);

        // Generate 50 random fake books
        Book::factory()->count(50)->create();
    }
}