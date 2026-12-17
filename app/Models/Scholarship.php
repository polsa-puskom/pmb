<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'amount',
        'quota',
        'start_date',
        'end_date',
        'requirements',
        'type',
        'status',
        'sponsor',
        'terms_conditions',
        'is_kip',
    ];

    protected $casts = [
        'requirements' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function approvedApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class)->where('status', 'approved');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
               $this->start_date <= now() && 
               $this->end_date >= now();
    }

    public function remainingQuota(): int
    {
        return $this->quota - $this->approvedApplications()->count();
    }

    public function scholarshipRequirements(): HasMany
    {
        return $this->hasMany(ScholarshipRequirement::class)->orderBy('order');
    }
}
