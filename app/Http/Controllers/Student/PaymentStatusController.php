<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PaymentStatusController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $form = $user->getForm;

        // Get biaya pendaftaran from prodi or default
        $biayaPendaftaran = 30000; // Default amount
        if ($form && $form->prodi && $form->prodi->biaya_pendaftaran) {
            $biayaPendaftaran = $form->prodi->biaya_pendaftaran;
        }

        // Basic data structure
        $detailedPaymentStatus = [
            'overall_status' => 'unpaid',
            'progress_percentage' => 0,
            'biaya_pendaftaran' => [
                'status' => 'unpaid',
                'amount' => $biayaPendaftaran,
                'description' => 'Biaya untuk pendaftaran sebagai calon mahasiswa'
            ],
            'biaya_registrasi' => [
                'status' => 'not_applicable',
                'amount' => 0,
                'required' => false,
                'description' => 'Biaya untuk registrasi sebagai mahasiswa'
            ],
            'next_action' => 'pay_registration_fee'
        ];

        // Check form payment (biaya pendaftaran)
        $formPayment = $user->payments()
            ->where('type_payment', 'form')
            ->where('status', 'approved')
            ->first();

        if ($formPayment) {
            $detailedPaymentStatus['biaya_pendaftaran']['status'] = 'paid';
            $detailedPaymentStatus['progress_percentage'] = 50;
            $detailedPaymentStatus['overall_status'] = 'partial';
            $detailedPaymentStatus['next_action'] = 'complete_form';
        }

        // Check if student passed and needs registration payment
        if ($form && $form->end_status === 'approved') {
            $detailedPaymentStatus['biaya_registrasi']['required'] = true;
            
            $registrationPayment = $user->registrationPayment;
            if ($registrationPayment) {
                $detailedPaymentStatus['biaya_registrasi']['status'] = $registrationPayment->is_fully_paid ? 'paid' : 'partial';
                $detailedPaymentStatus['biaya_registrasi']['amount'] = $registrationPayment->total_amount;
                $detailedPaymentStatus['biaya_registrasi']['paid_amount'] = $registrationPayment->paid_amount;
                $detailedPaymentStatus['biaya_registrasi']['remaining_amount'] = $registrationPayment->remaining_amount;
                $detailedPaymentStatus['biaya_registrasi']['payment_type'] = $registrationPayment->payment_type;
                
                if ($registrationPayment->is_fully_paid) {
                    $detailedPaymentStatus['progress_percentage'] = 100;
                    $detailedPaymentStatus['overall_status'] = 'paid';
                    $detailedPaymentStatus['next_action'] = 'wait_for_nim';
                } else {
                    $detailedPaymentStatus['progress_percentage'] = 50 + (($registrationPayment->paid_amount / $registrationPayment->total_amount) * 50);
                    $detailedPaymentStatus['overall_status'] = 'partial';
                    $detailedPaymentStatus['next_action'] = 'pay_registration';
                }
            } else {
                // Check if there's a registration fee set for this prodi
                $registrationFee = \App\Models\RegistrationFee::where('prodi_id', $form->prodi->id)
                    ->where('is_active', true)
                    ->first();
                
                if ($registrationFee) {
                    $detailedPaymentStatus['biaya_registrasi']['amount'] = $registrationFee->total_fee;
                    $detailedPaymentStatus['biaya_registrasi']['status'] = 'not_setup';
                    $detailedPaymentStatus['next_action'] = 'setup_registration_payment';
                } else {
                    $detailedPaymentStatus['biaya_registrasi']['status'] = 'not_configured';
                    $detailedPaymentStatus['next_action'] = 'wait_admin_setup';
                }
            }
        }

        // Get payment breakdown if registration payment exists
        $paymentBreakdown = null;
        $registrationPayment = $user->registrationPayment;
        
        if ($registrationPayment && $registrationPayment->remaining_amount > 0) {
            $installments = $user->studentInstallments()
                ->where('registration_payment_id', $registrationPayment->id)
                ->orderBy('installment_number')
                ->get();

            $pendingInstallments = $installments->where('status', 'pending');
            $overdueInstallments = $installments->where('status', 'overdue');
            $paidInstallments = $installments->where('status', 'paid');

            $paymentBreakdown = [
                'has_payment_plan' => true,
                'payment_type' => $registrationPayment->payment_type,
                'total_amount' => $registrationPayment->total_amount,
                'paid_amount' => $registrationPayment->paid_amount,
                'remaining_amount' => $registrationPayment->remaining_amount,
                'payment_progress' => $registrationPayment->payment_progress,
                'nim_issued' => $registrationPayment->nim_issued,
                'nim' => $registrationPayment->nim,
                'installments_summary' => [
                    'total' => $installments->count(),
                    'paid' => $paidInstallments->count(),
                    'pending' => $pendingInstallments->count(),
                    'overdue' => $overdueInstallments->count(),
                ],
                'pending_details' => $pendingInstallments->map(function ($installment) {
                    return [
                        'id' => $installment->id,
                        'installment_number' => $installment->installment_number,
                        'amount' => $installment->amount,
                        'due_date' => $installment->due_date,
                        'status' => $installment->status,
                        'payment_proof' => $installment->payment_proof
                    ];
                })->values()->toArray(),
                'overdue_details' => $overdueInstallments->map(function ($installment) {
                    return [
                        'id' => $installment->id,
                        'installment_number' => $installment->installment_number,
                        'amount' => $installment->amount,
                        'due_date' => $installment->due_date,
                        'status' => $installment->status,
                        'payment_proof' => $installment->payment_proof
                    ];
                })->values()->toArray(),
            ];
        }

        return Inertia::render('Student/PaymentStatus/Index', [
            'detailedPaymentStatus' => $detailedPaymentStatus,
            'paymentBreakdown' => $paymentBreakdown,
            'formPayment' => $formPayment ? [
                'id' => $formPayment->id,
                'amount' => $formPayment->amount,
                'bank' => $formPayment->bank,
                'account_name' => $formPayment->account_name,
                'account_number' => $formPayment->account_number,
                'date' => $formPayment->date,
                'status' => $formPayment->status,
                'note' => $formPayment->note
            ] : null,
            'form' => $form ? [
                'id' => $form->id,
                'status' => $form->status,
                'end_status' => $form->end_status,
                'prodi' => $form->prodi ? [
                    'id' => $form->prodi->id,
                    'nama_prodi' => $form->prodi->nama_prodi,
                    'kode_jurusan' => $form->prodi->kode_jurusan
                ] : null
            ] : null
        ]);
    }
}