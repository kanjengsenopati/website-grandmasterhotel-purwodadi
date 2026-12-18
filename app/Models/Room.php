<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Room extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'price_per_night', 'size_sqm', 'max_guests',
        'bed_type', 'short_description', 'description', 'amenities', 'images',
        'virtual_tour_scene_id', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
    ];

    public function virtualTourScene(): BelongsTo
    {
        return $this->belongsTo(VirtualTourScene::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->price_per_night, 0, ',', '.');
    }

    public function getCoverImageAttribute(): string
    {
        $path = ($this->images ?? [])[0] ?? null;
        if (! $path) {
            return 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=80';
        }

        return $this->resolveImageUrl($path);
    }

    /**
     * Mengembalikan seluruh URL foto kamar sesuai urutan unggahan di Admin Panel.
     *
     * @return list<string>
     */
    public function getGalleryImagesAttribute(): array
    {
        $paths = collect($this->images ?? [])
            ->filter(fn ($path) => is_string($path) && trim($path) !== '')
            ->values();

        if ($paths->isEmpty()) {
            return [$this->cover_image];
        }

        return $paths->map(fn (string $path): string => $this->resolveImageUrl($path))->all();
    }

    private function resolveImageUrl(string $path): string
    {
        return Str::startsWith($path, ['http://', 'https://', '/'])
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    }
}
