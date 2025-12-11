<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = ['title', 'description', 'category', 'published_date', 'color'];

    protected $casts = [
        'published_date' => 'date',
    ];
}
