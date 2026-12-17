<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StudentInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'registration_payment_id',
        'registration_fee_id',
        'type',
        'installment_number',
        'amount',
        'due_date',
        'status',
        'paid_date',
        'payment_proof',
        'notes'
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount' => 'decimal:2'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrationFee()
    {
        return $this->belongsTo(RegistrationFee::class);
    }

    public function registrationPayment()
    {
        return $this->belongsTo(StudentRegistrationPayment::class, 'registration_payment_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    // Methods
    public function isOverdue()
    {
        return $this->status === 'pending' && $this->due_date < Carbon::now();
    }

    public function markAsOverdue()
    {
        if ($this->isOverdue()) {
            $this->update(['status' => 'overdue']);
        }
    }

    public function markAsPaid($paymentProof = null)
    {
        $this->update([
            'status' => 'paid',
            'paid_date' => Carbon::now(),
            'payment_proof' => $paymentProof
        ]);
    }

    // Accessors
    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
