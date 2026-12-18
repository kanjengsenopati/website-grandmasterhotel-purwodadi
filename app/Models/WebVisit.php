<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebVisit extends Model
{
    protected $fillable = [
        'ip_address',
        'location',
        'isp',
        'browser',
        'device',
        'path',
        'user_agent',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
        ];
    }
}
