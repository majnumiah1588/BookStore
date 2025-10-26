<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /*
    Run the database seeds
    */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'id' => '9780132350884',
                'price' => 25.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt',
                'id' => '9780201616224',
                'price' => 29.50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Design Patterns: Elements of Reusable Object-Oriented Software',
                'author' => 'Erich Gamma',
                'id' => '9780201633610',
                'price' => 39.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Laravel Up & Running',
                'author' => 'Matt Stauffer',
                'id' => '9781492041211',
                'price' => 31.75,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'id' => '9780262033848',
                'price' => 49.99,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}