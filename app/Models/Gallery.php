<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = ['title', 'category', 'image', 'sort_order'];

    public function getImageUrlAttribute(): string
    {
        $path = (string) $this->image;
        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
