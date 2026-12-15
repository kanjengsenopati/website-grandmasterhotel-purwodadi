<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DiningVenue extends Model
{
    protected $fillable = [
        'name', 'slug', 'opening_hours', 'cuisine_type',
        'description', 'signature_menus', 'images', 'sort_order',
    ];

    protected $casts = [
        'signature_menus' => 'array',
        'images' => 'array',
    ];

    public function getCoverImageAttribute(): string
    {
        $path = ($this->images ?? [])[0] ?? null;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80';
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
