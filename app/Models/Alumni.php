<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumni extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'alumni';

    protected $fillable = [
        'nama',
        'prodi',
        'tahun_lulus',
        'karir',
        'perusahaan',
        'testimoni',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('foto')->singleFile();
    }
}
