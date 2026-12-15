<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class MiceVenue extends Model
{
    protected $fillable = [
        'name', 'slug', 'type', 'capacity_theater', 'capacity_banquet',
        'price_start', 'description', 'features', 'images',
        'virtual_tour_scene_id', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'images' => 'array',
    ];

    public function virtualTourScene(): BelongsTo
    {
        return $this->belongsTo(VirtualTourScene::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->price_start, 0, ',', '.');
    }

    public function getCoverImageAttribute(): string
    {
        $path = ($this->images ?? [])[0] ?? null;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1200&q=80';
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
