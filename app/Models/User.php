<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable // implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'phone',
        'roles',
        'registration_path',
        'has_chosen_path',
        'password',
        'is_Banned',
        'google_id',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'roles' => 'array',
    ];

    public function getRolesArray(): array
    {
        if (is_array($this->roles)) {
            return $this->roles;
        }
        
        if (is_string($this->roles)) {
            return json_decode($this->roles, true) ?? [];
        }
        
        return [];
    }

    public function isAdmin(): bool
    {
        return in_array('admin', $this->getRolesArray());
    }

    public function hasAnyRole(array $roles): bool
    {
        $userRoles = $this->getRolesArray();
        return count(array_intersect($roles, $userRoles)) > 0;
    }

    public function getForm(): HasOne
    {
        return $this->hasOne(Form::class);
    }

    public function hasRole($role)
    {
        return in_array($role, $this->getRolesArray());
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function registrationPayment()
    {
        return $this->hasOne(StudentRegistrationPayment::class);
    }

    public function hasScholarship()
    {
        return $this->scholarshipApplications()
            ->where('status', 'approved')
            ->whereHas('scholarship', function ($q) {
                $q->where('is_kip', false); // Exclude KIP scholarships
            })
            ->exists();
    }

    // Check if user has any approved scholarship (including KIP)
    public function hasAnyScholarship()
    {
        return $this->scholarshipApplications()
            ->where('status', 'approved')
            ->exists();
    }

    // Alias untuk backward compatibility
    public function hasFullScholarship()
    {
        return $this->hasScholarship();
    }

    public function getProdi(): HasOne
    {
        return $this->hasOne(Prodi::class, 'id');
    }

    public function getProgress()
    {
        $form = $this->getForm;

        if (!$form) {
            return null;
        }

        $percent = [
            'personal' => 0,
            'address' => 0,
            'education' => 0,
            'parent' => 0,
            'document' => 0,
        ];

        $fieldObject = [
            'personal' => ['gender', 'religion', 'birth_date', 'birth_place_city', 'birth_place_province', 'birth_place_country', 'national_id'],
            'address' => ['address', 'city', 'province', 'subdistrict', 'country', 'postal_code', 'rt', 'rw', 'phone_number'],
            'education' => ['last_education', 'education_number', 'education_name', 'education_city', 'education_province', 'education_subdistrict', 'education_country', 'education_postal_code', 'education_graduation_year', 'education_major', 'education_grade'],
            'parent' => ['father_name', 'father_birth_date', 'father_place', 'father_last_education', 'father_job', 'father_phone', 'father_email', 'mother_name', 'mother_birth_date', 'mother_place', 'mother_last_education', 'mother_job', 'mother_email', 'mother_phone'],
            'document' => ['ktp', 'foto', 'ijazah', 'kartu_keluarga'],
        ];

        foreach ($fieldObject as $key => $field) {
            foreach ($field as $f) {
                if ($form[$f] != null && $key != 'document') {
                    $percent[$key] += 1;
                } else if ($form->hasMedia($f) && $key == 'document') {
                    $percent[$key] += 1;
                }
            }
            $percent[$key] = ($percent[$key] / count($field)) * 100;
        }
        return $percent;
    }

    public function health(): HasOne
    {
        return $this->hasOne(Health::class);
    }

    public function historyExam(): HasMany
    {
        return $this->hasMany(ExamHistory::class);
    }

    public function getInterviews(): HasOne
    {
        return $this->hasOne(Interviews::class);
    }

    public function scholarshipApplications(): HasMany
    {
        return $this->hasMany(ScholarshipApplication::class);
    }

    public function studentInstallments(): HasMany
    {
        return $this->hasMany(StudentInstallment::class);
    }

    // Check if student can receive NIM (all installments paid and not overdue)
    public function canReceiveNim(): bool
    {
        $installments = $this->studentInstallments;
        
        if ($installments->isEmpty()) {
            return true; // No installments = can receive NIM
        }

        // Check if all installments are paid
        $allPaid = $installments->every(function ($installment) {
            return $installment->status === 'paid';
        });

        // Check if any installment is overdue
        $hasOverdue = $installments->contains(function ($installment) {
            return $installment->status === 'overdue';
        });

        return $allPaid && !$hasOverdue;
    }

    // Get installment summary
    public function getInstallmentSummary(): array
    {
        $paymentId = $this->registrationPayment?->id;
        $installments = $this->studentInstallments()
            ->when($paymentId, function ($q) use ($paymentId) {
                $q->where('registration_payment_id', $paymentId);
            })
            ->orderBy('installment_number')
            ->get();

        return [
            'total_installments' => $installments->count(),
            'paid_installments' => $installments->where('status', 'paid')->count(),
            'pending_installments' => $installments->where('status', 'pending')->count(),
            'overdue_installments' => $installments->where('status', 'overdue')->count(),
            'next_due_date' => $installments->where('status', 'pending')->first()?->due_date,
            'can_receive_nim' => $this->canReceiveNim()
        ];
    }

    // Get detailed payment status for dashboard
    public function getDetailedPaymentStatus(): array
    {
        $form = $this->getForm;
        $registrationPayment = $this->registrationPayment;
        
        // Check basic form submission payment (biaya pendaftaran)
        $formPayment = $this->payments()->where('type_payment', 'form')->where('status', 'approved')->first();
        
        $result = [
            'has_form' => $form ? true : false,
            'form_status' => $form?->status ?? 'not_created',
            'biaya_pendaftaran' => [
                'required' => true,
                'amount' => 30000, // Default amount, bisa diambil dari settings
                'status' => $formPayment ? 'paid' : 'unpaid',
                'paid_date' => $formPayment?->created_at,
                'description' => 'Biaya untuk pendaftaran sebagai calon mahasiswa'
            ],
            'biaya_registrasi' => [
                'required' => false,
                'amount' => 0,
                'status' => 'not_applicable',
                'description' => 'Biaya untuk registrasi sebagai mahasiswa'
            ],
            'overall_status' => 'unpaid',
            'progress_percentage' => 0,
            'next_action' => 'pay_registration_fee'
        ];

        // If form payment is done, check registration payment
        if ($formPayment) {
            $result['progress_percentage'] = 50; // Form payment done
            $result['overall_status'] = 'partial';
            $result['next_action'] = 'complete_form';
            
            if ($form && $form->end_status === 'approved') {
                // Student passed, now need registration payment
                if ($registrationPayment) {
                    $result['biaya_registrasi'] = [
                        'required' => true,
                        'amount' => $registrationPayment->total_amount,
                        'paid_amount' => $registrationPayment->paid_amount,
                        'remaining_amount' => $registrationPayment->remaining_amount,
                        'status' => $registrationPayment->is_fully_paid ? 'paid' : 'partial',
                        'payment_type' => $registrationPayment->payment_type,
                        'description' => 'Biaya untuk registrasi sebagai mahasiswa',
                        'installments_summary' => $this->getInstallmentSummary()
                    ];
                    
                    if ($registrationPayment->is_fully_paid) {
                        $result['progress_percentage'] = 100;
                        $result['overall_status'] = 'paid';
                        $result['next_action'] = 'wait_for_nim';
                    } else {
                        $result['progress_percentage'] = 50 + (($registrationPayment->paid_amount / $registrationPayment->total_amount) * 50);
                        $result['overall_status'] = 'partial';
                        $result['next_action'] = 'pay_registration';
                    }
                } else {
                    $result['biaya_registrasi']['required'] = true;
                    $result['biaya_registrasi']['status'] = 'not_setup';
                    $result['next_action'] = 'setup_registration_payment';
                }
            }
        }

        return $result;
    }
}
