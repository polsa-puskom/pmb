<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentRegistrationPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'registration_fee_id',
        'payment_type',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'nim_issued',
        'nim',
        'nim_issued_at',
        'nim_issued_by',
        'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'nim_issued' => 'boolean',
        'nim_issued_at' => 'datetime'
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registrationFee(): BelongsTo
    {
        return $this->belongsTo(RegistrationFee::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(StudentInstallment::class, 'registration_payment_id');
    }

    public function nimIssuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nim_issued_by');
    }

    // Accessors
    public function getFormattedTotalAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedPaidAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->paid_amount, 0, ',', '.');
    }

    public function getFormattedRemainingAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->remaining_amount, 0, ',', '.');
    }

    public function getPaymentProgressAttribute(): float
    {
        if ($this->total_amount == 0) return 0;
        return ($this->paid_amount / $this->total_amount) * 100;
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function getCanIssueNimAttribute(): bool
    {
        return $this->is_fully_paid && !$this->nim_issued;
    }

    // Scopes
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPaymentType($query, $type)
    {
        return $query->where('payment_type', $type);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeWithNim($query)
    {
        return $query->where('nim_issued', true);
    }

    public function scopeWithoutNim($query)
    {
        return $query->where('nim_issued', false);
    }
}
