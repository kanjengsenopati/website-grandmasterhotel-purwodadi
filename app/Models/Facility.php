<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Facility extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'opening_hours',
        'description', 'images', 'sort_order',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function getCoverImageAttribute(): string
    {
        $path = ($this->images ?? [])[0] ?? null;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1200&q=80';
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
