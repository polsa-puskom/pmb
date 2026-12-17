<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentInstallment;
use App\Models\User;
use App\Notifications\Candidate;
use App\Jobs\SendNotificationByWhatsApp;
use App\Jobs\SendEmailJob;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class StudentInstallmentController extends Controller
{
    public function index(Request $request): Response
    {
        $query = StudentInstallment::with(['user', 'registrationFee'])
            ->orderBy('due_date', 'asc');

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by search (user name)
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $installments = $query->paginate(20)->withQueryString();

        // Get summary statistics
        $summary = [
            'total' => StudentInstallment::count(),
            'pending' => StudentInstallment::where('status', 'pending')->count(),
            'paid' => StudentInstallment::where('status', 'paid')->count(),
            'overdue' => StudentInstallment::where('status', 'overdue')->count(),
        ];

        return Inertia::render('Admin/StudentInstallments/Index', [
            'installments' => $installments,
            'summary' => $summary,
            'filters' => $request->only(['status', 'search'])
        ]);
    }

    public function show(StudentInstallment $installment): Response
    {
        $installment->load(['user', 'registrationFee']);
        
        // Get all installments for this user
        $userInstallments = StudentInstallment::where('user_id', $installment->user_id)
            ->where('registration_fee_id', $installment->registration_fee_id)
            ->orderBy('installment_number')
            ->get();

        return Inertia::render('Admin/StudentInstallments/Show', [
            'installment' => $installment,
            'userInstallments' => $userInstallments,
            'canReceiveNim' => $installment->user->canReceiveNim()
        ]);
    }

    public function approve(StudentInstallment $installment): RedirectResponse
    {
        // Set installment to paid
        $installment->markAsPaid($installment->payment_proof);

        // Roll up totals to registration payment summary
        $payment = $installment->registrationPayment;
        if (!$payment) {
            // Fallback: latest payment for the user
            $payment = \App\Models\StudentRegistrationPayment::where('user_id', $installment->user_id)
                ->latest('id')
                ->first();
        }

        if ($payment) {
            // Recalculate based on all PAID installments to avoid double-counting
            $paidTotal = \App\Models\StudentInstallment::where('registration_payment_id', $payment->id)
                ->where('status', 'paid')
                ->sum('amount');

            $payment->paid_amount = $paidTotal;
            $payment->remaining_amount = max(0, $payment->total_amount - $paidTotal);
            $payment->status = $payment->remaining_amount <= 0 ? 'completed' : 'partial';
            $payment->save();
        }

        // Send notification to student
        try {
            $user = $installment->user;
            $isFullyPaid = $payment && $payment->remaining_amount <= 0;
            $installmentLabel = $installment->installment_number == 0
                ? 'Uang Muka'
                : 'Cicilan ke-' . $installment->installment_number;

            if ($isFullyPaid) {
                $message = "*Pembayaran Registrasi Lunas!*\nSelamat, seluruh pembayaran registrasi Anda telah diterima. Silakan tunggu proses penerbitan NIM.\n\n~PMB Politeknik Sawunggalih Aji";
                $notifMsg = 'Selamat, seluruh pembayaran registrasi Anda telah diterima. Silakan tunggu proses penerbitan NIM.';
            } else {
                $message = "*Pembayaran Diterima!*\n{$installmentLabel} sebesar Rp" . number_format($installment->amount, 0, ',', '.') . " telah disetujui.\n\n~PMB Politeknik Sawunggalih Aji";
                $notifMsg = "{$installmentLabel} sebesar Rp" . number_format($installment->amount, 0, ',', '.') . " telah disetujui.";
            }

            if ($user->phone) {
                dispatch(new SendNotificationByWhatsApp($user->phone, $message));
            }

            if ($user->email) {
                dispatch(new SendEmailJob([
                    'email' => $user->email,
                    'name' => $user->name,
                    'message' => $notifMsg,
                ]));
            }

            $user->notify(new Candidate('Pembayaran Registrasi', $notifMsg));
        } catch (\Exception $e) {
            \Log::error('Failed to send installment approval notification: ' . $e->getMessage());
        }

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Pembayaran cicilan berhasil disetujui.'
        ]);

        return redirect()->back();    }

    public function reject(Request $request, StudentInstallment $installment): RedirectResponse
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        $installment->update([
            'status' => 'pending',
            'notes' => $request->notes,
            'payment_proof' => null
        ]);

        // Send rejection notification
        try {
            $user = $installment->user;
            $installmentLabel = $installment->installment_number == 0
                ? 'Uang Muka'
                : 'Cicilan ke-' . $installment->installment_number;
            $message = "*Pembayaran Ditolak*\n{$installmentLabel} Anda ditolak. Alasan: {$request->notes}\nSilakan upload ulang bukti pembayaran.\n\n~PMB Politeknik Sawunggalih Aji";
            $notifMsg = "{$installmentLabel} ditolak. Alasan: {$request->notes}. Silakan upload ulang bukti pembayaran.";

            if ($user->phone) {
                dispatch(new SendNotificationByWhatsApp($user->phone, $message));
            }
            if ($user->email) {
                dispatch(new SendEmailJob(['email' => $user->email, 'name' => $user->name, 'message' => $notifMsg]));
            }
            $user->notify(new Candidate('Pembayaran Ditolak', $notifMsg));
        } catch (\Exception $e) {
            \Log::error('Failed to send installment rejection notification: ' . $e->getMessage());
        }

        session()->flash('alert', [
            'type' => 'warning',
            'message' => 'Pembayaran cicilan ditolak. Mahasiswa akan mendapat notifikasi.'
        ]);

        return redirect()->back();
    }

    public function updateNotes(Request $request, StudentInstallment $installment): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        $installment->update([
            'notes' => $request->notes
        ]);

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Catatan berhasil diperbarui.'
        ]);

        return redirect()->back();
    }

    public function destroy(StudentInstallment $installment): RedirectResponse
    {
        $installment->delete();

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Cicilan berhasil dihapus.'
        ]);

        return redirect()->back();
    }

    // Check students who can receive NIM
    public function nimEligibility(): Response
    {
        $users = User::whereHas('studentInstallments')
            ->with(['studentInstallments', 'getForm.prodi'])
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'prodi' => $user->getForm?->prodi?->nama_prodi,
                    'can_receive_nim' => $user->canReceiveNim(),
                    'installment_summary' => $user->getInstallmentSummary(),
                    'registration_payment_id' => $user->registrationPayment?->id,
                    'nim_issued' => $user->registrationPayment?->nim_issued,
                    'nim' => $user->registrationPayment?->nim,
                ];
            });

        return Inertia::render('Admin/StudentInstallments/NimEligibility', [
            'users' => $users
        ]);
    }
}

