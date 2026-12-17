<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InformasiProdi extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'informasi_prodi';

    protected $fillable = [
        'nama_prodi',
        'jenjang',
        'akreditasi',
        'fakultas',
        'deskripsi',
        'prospek_karir',
        'keunggulan',
        'fasilitas',
        'is_active',
    ];

    protected $casts = [
        'prospek_karir' => 'array',
        'keunggulan'    => 'array',
        'fasilitas'     => 'array',
        'is_active'     => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('foto')->singleFile();
    }
}
