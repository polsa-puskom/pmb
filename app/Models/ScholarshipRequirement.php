<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'scholarship_id',
        'name',
        'description',
        'is_required',
        'file_types',
        'max_size',
        'order'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function getFileTypesArrayAttribute()
    {
        return explode(',', $this->file_types);
    }

    public function getMaxSizeMbAttribute()
    {
        return $this->max_size / 1024;
    }
}
