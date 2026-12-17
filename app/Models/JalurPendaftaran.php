<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JalurPendaftaran extends Model
{
    use HasFactory;

    protected $table = 'jalur_pendaftaran';

    protected $fillable = [
        'nama',
        'slug',
        'warna',
        'deskripsi',
        'persyaratan',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'persyaratan' => 'array',
        'is_active'   => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }
}
