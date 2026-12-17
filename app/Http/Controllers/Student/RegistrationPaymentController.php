<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\RegistrationFee;
use App\Models\StudentRegistrationPayment;
use App\Models\StudentInstallment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class RegistrationPaymentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Pastikan user memiliki form dengan prodi terpilih
        $form = $user->getForm;
        if (!$form || !$form->prodi) {
            return redirect()->route('form.submission');
        }

        // Jika mahasiswa mendapat beasiswa, tidak perlu bayar registrasi
        if ($user->hasAnyScholarship()) {
            return Inertia::render('Student/RegistrationPayment/Index', [
                'registrationFee' => null,
                'hasExistingInstallments' => false,
                'isScholarshipStudent' => true,
                'message' => 'Selamat! Anda mendapat beasiswa dan dibebaskan dari biaya registrasi.'
            ]);
        }

        // Cek apakah sudah ada pembayaran registrasi
        $existingPayment = StudentRegistrationPayment::where('user_id', $user->id)->first();
        
        // Jika sudah ada pembayaran, tampilkan status di halaman yang sama
        if ($existingPayment) {
            return $this->status();
        }
        
        // Cari biaya registrasi berdasarkan prodi dari form
        $registrationFee = RegistrationFee::where('prodi_id', $form->prodi->id)
            ->where('is_active', true)
            ->first();

        if (!$registrationFee) {
            return redirect()->back()->with('error', 'Biaya registrasi untuk program studi Anda belum tersedia');
        }
        
        // Cek apakah sudah ada cicilan
        $hasExistingInstallments = StudentInstallment::where('user_id', $user->id)
            ->where('type', 'registration')
            ->exists();

        return Inertia::render('Student/RegistrationPayment/Index', [
            'registrationFee' => [
                'id' => $registrationFee->id,
                'program_name' => $registrationFee->program_name,
                'program_code' => $registrationFee->program_code,
                'total_fee' => $registrationFee->total_fee,
                'allow_installments' => $registrationFee->allow_installments,
                'max_installments' => $registrationFee->max_installments,
                'down_payment' => $registrationFee->down_payment,
                'description' => $registrationFee->description,
            ],
            'hasExistingInstallments' => $hasExistingInstallments
        ]);
    }

    public function chooseFullPayment(Request $request)
    {
        $user = Auth::user();

        // Pastikan user memiliki form dengan prodi terpilih
        $form = $user->getForm;
        if (!$form || !$form->prodi) {
            return redirect()->route('form.submission');
        }

        // Cari biaya registrasi
        $registrationFee = RegistrationFee::where('prodi_id', $form->prodi->id)
            ->where('is_active', true)
            ->first();

        if (!$registrationFee) {
            session()->flash('alert', [
                'type' => 'warning',
                'message' => 'Biaya registrasi tidak ditemukan untuk program studi Anda.'
            ]);
            return redirect()->back();
        }

        // Cek apakah sudah ada pembayaran
        $existingPayment = StudentRegistrationPayment::where('user_id', $user->id)->first();
        
        if ($existingPayment) {
            session()->flash('alert', [
                'type' => 'info',
                'message' => 'Anda sudah memiliki rencana pembayaran registrasi. Menampilkan status pembayaran.'
            ]);
            return redirect()->route('student.registration-payment.status');
        }

        DB::beginTransaction();
        try {
            // Cleanup cicilan lama yang dibuat otomatis (tanpa payment id)
            \App\Models\StudentInstallment::where('user_id', $user->id)
                ->where('registration_fee_id', $registrationFee->id)
                ->whereNull('registration_payment_id')
                ->delete();

            // Buat record pembayaran registrasi
            $payment = StudentRegistrationPayment::create([
                'user_id' => $user->id,
                'registration_fee_id' => $registrationFee->id,
                'payment_type' => 'full',
                'total_amount' => $registrationFee->total_fee,
                'paid_amount' => 0,
                'remaining_amount' => $registrationFee->total_fee,
                'status' => 'pending'
            ]);

            // Buat satu installment untuk pembayaran penuh
            StudentInstallment::create([
                'user_id' => $user->id,
                'registration_fee_id' => $registrationFee->id,
                'registration_payment_id' => $payment->id,
                'type' => 'registration',
                'installment_number' => 1,
                'amount' => $registrationFee->total_fee,
                'due_date' => now()->addDays(7), // 7 hari untuk bayar
                'status' => 'pending',
                'description' => 'Pembayaran Registrasi Lunas'
            ]);

            DB::commit();

            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Pilihan pembayaran lunas berhasil dibuat. Silakan lakukan pembayaran.'
            ]);
            // Arahkan ke halaman status pembayaran agar tidak memicu auto generate cicilan
            return redirect()->route('student.registration-payment.status');

        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
            return redirect()->back();
        }
    }

    public function chooseInstallmentPayment(Request $request)
    {
        $user = Auth::user();

        // Pastikan user memiliki form dengan prodi terpilih
        $form = $user->getForm;
        if (!$form || !$form->prodi) {
            return redirect()->route('form.submission');
        }

        // Cari biaya registrasi
        $registrationFee = RegistrationFee::where('prodi_id', $form->prodi->id)
            ->where('is_active', true)
            ->first();

        if (!$registrationFee) {
            session()->flash('alert', [
                'type' => 'warning',
                'message' => 'Biaya registrasi tidak ditemukan untuk program studi Anda.'
            ]);
            return redirect()->back();
        }

        if (!$registrationFee->allow_installments) {
            session()->flash('alert', [
                'type' => 'warning',
                'message' => 'Program studi ini tidak mengizinkan pembayaran cicilan.'
            ]);
            return redirect()->back();
        }

        // Cek apakah sudah ada pembayaran
        $existingPayment = StudentRegistrationPayment::where('user_id', $user->id)->first();
        
        if ($existingPayment) {
            session()->flash('alert', [
                'type' => 'info',
                'message' => 'Anda sudah memiliki rencana pembayaran registrasi. Menampilkan status pembayaran.'
            ]);
            return redirect()->route('student.registration-payment.status');
        }

        DB::beginTransaction();
        try {
            // Cleanup cicilan lama yang dibuat otomatis (tanpa payment id)
            \App\Models\StudentInstallment::where('user_id', $user->id)
                ->where('registration_fee_id', $registrationFee->id)
                ->whereNull('registration_payment_id')
                ->delete();

            // Buat record pembayaran registrasi
            $payment = StudentRegistrationPayment::create([
                'user_id' => $user->id,
                'registration_fee_id' => $registrationFee->id,
                'payment_type' => 'installment',
                'total_amount' => $registrationFee->total_fee,
                'paid_amount' => 0,
                'remaining_amount' => $registrationFee->total_fee,
                'status' => 'pending'
            ]);

            // Hitung cicilan
            $downPayment = $registrationFee->down_payment ?? 0;
            $remainingAmount = $registrationFee->total_fee - $downPayment;
            $installmentAmount = $remainingAmount / $registrationFee->max_installments;

            // Buat cicilan uang muka jika ada
            if ($downPayment > 0) {
                StudentInstallment::create([
                    'user_id' => $user->id,
                    'registration_fee_id' => $registrationFee->id,
                    'registration_payment_id' => $payment->id,
                    'type' => 'registration',
                    'installment_number' => 0, // Uang muka
                    'amount' => $downPayment,
                    'due_date' => now()->addDays(7),
                    'status' => 'pending',
                    'description' => 'Uang Muka Registrasi'
                ]);
            }

            // Buat cicilan bulanan
            for ($i = 1; $i <= $registrationFee->max_installments; $i++) {
                StudentInstallment::create([
                    'user_id' => $user->id,
                    'registration_fee_id' => $registrationFee->id,
                    'registration_payment_id' => $payment->id,
                    'type' => 'registration',
                    'installment_number' => $i,
                    'amount' => $installmentAmount,
                    'due_date' => now()->addMonths($i),
                    'status' => 'pending',
                    'description' => "Cicilan Registrasi ke-{$i}"
                ]);
            }

            DB::commit();

            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Rencana cicilan berhasil dibuat. Silakan mulai dengan pembayaran pertama.'
            ]);
            return redirect()->route('student.registration-payment.status');

        } catch (\Exception $e) {
            DB::rollback();
            session()->flash('alert', [
                'type' => 'danger',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
            return redirect()->back();
        }
    }

    public function status()
    {
        $user = Auth::user();
        
        $payment = StudentRegistrationPayment::with(['registrationFee', 'installments'])
            ->where('user_id', $user->id)
            ->first();

        if (!$payment) {
            return redirect()->route('student.registration-payment.index')
                ->with('info', 'Anda belum memiliki rencana pembayaran registrasi');
        }

        // Ambil daftar cicilan berdasarkan payment id agar tidak tercampur
        $installments = StudentInstallment::where('user_id', $user->id)
            ->where('registration_payment_id', $payment->id)
            ->orderBy('installment_number')
            ->get();

        return Inertia::render('Student/RegistrationPayment/Status', [
            'payment' => [
                'id' => $payment->id,
                'payment_type' => $payment->payment_type,
                'total_amount' => $payment->total_amount,
                'paid_amount' => $payment->paid_amount,
                'remaining_amount' => $payment->remaining_amount,
                'status' => $payment->status,
                'nim_issued' => $payment->nim_issued,
                'nim' => $payment->nim,
                'nim_issued_at' => $payment->nim_issued_at,
                'payment_progress' => $payment->payment_progress,
                'is_fully_paid' => $payment->is_fully_paid,
                'formatted_total_amount' => $payment->formatted_total_amount,
                'formatted_paid_amount' => $payment->formatted_paid_amount,
                'formatted_remaining_amount' => $payment->formatted_remaining_amount,
                'registration_fee' => [
                    'program_name' => optional($payment->registrationFee)->program_name,
                    'program_code' => optional($payment->registrationFee)->program_code,
                ]
            ],
            'installments' => $installments->map(function ($installment) {
                return [
                    'id' => $installment->id,
                    'installment_number' => $installment->installment_number,
                    'amount' => $installment->amount,
                    'due_date' => $installment->due_date,
                    'paid_date' => $installment->paid_date,
                    'status' => $installment->status,
                    'description' => $installment->description,
                    'payment_proof' => $installment->payment_proof,
                    'formatted_amount' => $installment->formatted_amount,
                ];
            })
        ]);
    }
}
