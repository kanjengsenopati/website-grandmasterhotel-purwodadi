<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Promo extends Model
{
    protected $fillable = [
        'title', 'slug', 'badge', 'price_label', 'valid_until',
        'description', 'terms', 'image', 'is_active',
    ];

    protected $casts = [
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        $path = (string) $this->image;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80';
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
