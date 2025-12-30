<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model

{
    use HasFactory;
    //protected fillable permet de securiser les champs qui peuvent être remplis en masse
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'published'
    ];

    protected $casts = [
        'published' => 'boolean',
    ];
}

