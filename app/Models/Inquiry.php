<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'inquiry_type', 'reference_name', 'guest_name', 'guest_phone',
        'guest_email', 'check_in', 'check_out', 'guests_count', 'notes', 'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];
}
