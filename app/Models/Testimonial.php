<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['guest_name', 'guest_origin', 'rating', 'comment', 'is_published'];

    protected $casts = [
        'is_published' => 'boolean',
    ];
}
