<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'prodi_id',
        'program_name',
        'program_code',
        'total_fee',
        'allow_installments',
        'max_installments',
        'down_payment',
        'description',
        'is_active'
    ];

    protected $casts = [
        'total_fee' => 'decimal:2',
        'down_payment' => 'decimal:2',
        'allow_installments' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Helper method to get formatted fee
    public function getFormattedTotalFeeAttribute()
    {
        return 'Rp ' . number_format($this->total_fee, 0, ',', '.');
    }

    // Helper method to get formatted down payment
    public function getFormattedDownPaymentAttribute()
    {
        return $this->down_payment ? 'Rp ' . number_format($this->down_payment, 0, ',', '.') : null;
    }

    // Calculate installment amount
    public function getInstallmentAmountAttribute()
    {
        if (!$this->allow_installments || $this->max_installments <= 1) {
            return $this->total_fee;
        }

        $remaining = $this->total_fee - ($this->down_payment ?? 0);
        return $remaining / $this->max_installments;
    }

    // Get formatted installment amount
    public function getFormattedInstallmentAmountAttribute()
    {
        return 'Rp ' . number_format($this->installment_amount, 0, ',', '.');
    }

    // Relationship to Prodi
    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    // Get program name from prodi or fallback to manual input
    public function getProgramNameAttribute($value)
    {
        return $this->prodi ? $this->prodi->nama_prodi : $value;
    }

    // Get program code from prodi or fallback to manual input
    public function getProgramCodeAttribute($value)
    {
        return $this->prodi ? $this->prodi->kode_jurusan : $value;
    }

    // Relationship to StudentInstallment
    public function studentInstallments()
    {
        return $this->hasMany(StudentInstallment::class);
    }

    // Create installments for a student
    public function createInstallmentsForStudent(User $user, $startDate = null)
    {
        if (!$this->allow_installments) {
            return false;
        }

        $startDate = $startDate ?? now();
        $installments = [];

        // Create down payment if exists
        if ($this->down_payment > 0) {
            $installments[] = [
                'user_id' => $user->id,
                'registration_fee_id' => $this->id,
                'installment_number' => 0, // Down payment
                'amount' => $this->down_payment,
                'due_date' => $startDate,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        // Create regular installments
        $remainingAmount = $this->total_fee - ($this->down_payment ?? 0);
        $installmentAmount = $remainingAmount / $this->max_installments;

        for ($i = 1; $i <= $this->max_installments; $i++) {
            $dueDate = $startDate->copy()->addMonths($i);
            
            $installments[] = [
                'user_id' => $user->id,
                'registration_fee_id' => $this->id,
                'installment_number' => $i,
                'amount' => $installmentAmount,
                'due_date' => $dueDate,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        StudentInstallment::insert($installments);
        return true;
    }
}