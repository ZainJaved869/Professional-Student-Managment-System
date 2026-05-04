<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model as Eloquent;

class Book extends Eloquent
{
    protected $fillable = ['title', 'author', 'isbn', 'publisher', 'published_year', 'edition', 'quantity', 'status', 'category', 'description'];
}
