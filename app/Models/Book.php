<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory; // ✅ This enables Book::factory()

    protected $fillable = [
        'title',
        'author',
        'id',
        'price',
        'isbn',
        'stock'
    ];
}