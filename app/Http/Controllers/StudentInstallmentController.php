<?php

namespace App\Http\Controllers;

use App\Models\StudentInstallment;
use App\Models\RegistrationFee;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class StudentInstallmentController extends Controller
{
    public function index(): Response|RedirectResponse
    {
        $user = auth()->user();
        $form = $user->getForm;
        if (!$form || !$form->prodi) {
            return redirect()->route('form.submission');
        }

        // Harus sudah memiliki rencana pembayaran registrasi
        $registrationPayment = $user->registrationPayment;
        if (!$registrationPayment) {
            return redirect()->route('student.registration-payment.index');
        }

        // Ambil fee terkait
        $registrationFee = RegistrationFee::where('id', $registrationPayment->registration_fee_id)
            ->where('is_active', true)
            ->first();

        if (!$registrationFee) {
            return redirect()->route('student.registration-payment.index');
        }

        // Ambil cicilan berdasarkan rencana pembayaran (tanpa auto-generate)
        $installments = $user->studentInstallments()
            ->where('registration_payment_id', $registrationPayment->id)
            ->orderBy('installment_number')
            ->get();

        // Update overdue status
        $installments->each(function ($installment) {
            $installment->markAsOverdue();
        });

        // Get web settings for bank info
        $webSettings = WebSettings::first();

        return Inertia::render('Student/Installments/Index', [
            'registrationFee' => $registrationFee,
            'installments' => $installments,
            'installmentSummary' => $user->getInstallmentSummary(),
            'canReceiveNim' => $user->canReceiveNim(),
            'bank_info' => [
                'bank_name' => $webSettings?->payment_bank ?? null,
                'account_number' => $webSettings?->payment_account ?? null,
                'account_name' => $webSettings?->payment_name ?? null,
            ],
        ]);
    }

    public function uploadPaymentProof(Request $request, StudentInstallment $installment): RedirectResponse
    {
        $request->validate([
            'payment_proof' => ['required', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:2048']
        ]);

        // Check if user owns this installment
        if ($installment->user_id !== auth()->id()) {
            abort(403);
        }

        // Store payment proof
        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        
        $installment->update([
            'payment_proof' => $path,
            'status' => 'pending' // Keep as pending until admin approves
        ]);

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.'
        ]);

        return redirect()->back();
    }

    public function show(StudentInstallment $installment): Response
    {
        // Check if user owns this installment
        if ($installment->user_id !== auth()->id()) {
            abort(403);
        }

        $installment->load('registrationFee');

        return Inertia::render('Student/Installments/Show', [
            'installment' => $installment
        ]);
    }
}
