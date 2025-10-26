<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    protected $model = \App\Models\Book::class;

    public function definition(): array
    {
         return [
            'title' => $this->faker->sentence(3),                 // Example: "Mastering PHP Basics"
            'author' => $this->faker->name(),                     // Example: "John Doe"
            'isbn' => $this->faker->unique()->isbn13(),           // Random unique ISBN-13 number
            'price' => $this->faker->randomFloat(2, 5, 100),      // Price between 5 and 100
            'stock' => $this->faker->numberBetween(1, 200),       // Stock quantity between 1–200
        ];
    }
}