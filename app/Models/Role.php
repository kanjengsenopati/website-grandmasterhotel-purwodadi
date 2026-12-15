<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const MODULES = [
        'inquiries' => 'Permintaan Reservasi (WhatsApp Leads)',
        'rooms' => 'Kamar & Suite',
        'mice' => 'Ballroom & MICE',
        'dining' => 'Dining & Restoran',
        'facilities' => 'Fasilitas Hotel',
        'promos' => 'Promo & Penawaran',
        'virtual_tours' => 'Tour 360° & Street View',
        'galleries' => 'Galeri Foto',
        'testimonials' => 'Testimoni Tamu',
        'site_settings' => 'Tema, Pengaturan & Visibilitas Publik',
        'users' => 'Manajemen Pengguna (Users)',
        'roles' => 'Role & Hak Akses',
    ];

    protected $fillable = [
        'name', 'slug', 'description', 'permissions', 'is_system',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_system' => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
