<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VirtualTourScene extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'panorama_image', 'description',
        'initial_yaw', 'initial_pitch', 'hotspots', 'is_default', 'sort_order',
    ];

    protected $casts = [
        'hotspots' => 'array',
        'is_default' => 'boolean',
        'initial_yaw' => 'float',
        'initial_pitch' => 'float',
    ];

    public function getPanoramaUrlAttribute(): string
    {
        $path = (string) $this->panorama_image;

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
