<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Payment;
use App\Jobs\SendEmailJob;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use App\Notifications\Candidate;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PaymentRequest;
use Illuminate\Http\RedirectResponse;
use App\Jobs\SendNotificationByWhatsApp;
use Illuminate\Support\Facades\Redirect;
use App\Traits\WhatsappNotificationTrait;

class PaymentController extends Controller
{

    use WhatsappNotificationTrait;

    public function index(Request $request): Response
    {
        $user = User::find(auth()->user()->id)->payments()->get();
        $authUser = $request->user();
        $form = $authUser->getForm;
        
        // Get biaya pendaftaran from prodi (0 jika beasiswa)
        $biayaPendaftaran = $authUser->hasAnyScholarship() ? 0 : ($form?->prodi?->biaya_pendaftaran ?? 0);
        
        // Get web settings for bank info
        $webSettings = WebSettings::first();
        
        return Inertia::render(
            'Form/Payment',
            [
                'payment' => $request->user()->payments->map(function ($payment) {
                    return [
                        ...$payment->toArray(),
                        'image' => $payment->getFirstMediaUrl('image'),
                    ];
                }),
                'user_info' => $user,
                'biaya_pendaftaran' => $biayaPendaftaran,
                'is_scholarship' => $authUser->hasAnyScholarship(),
                'prodi_name' => $form?->prodi?->nama_prodi ?? null,
                'bank_info' => [
                    'bank_name' => $webSettings?->payment_bank ?? null,
                    'account_number' => $webSettings?->payment_account ?? null,
                    'account_name' => $webSettings?->payment_name ?? null,
                ],
            ]
        );
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        try {
            $request->validated();
            $web_setting = WebSettings::first();
            
            $payment = User::find(auth()->user()->id)->payments()->create([
                'bank' => $request->bank,
                'account_name' => $request->account_name,
                'account_number' => preg_replace('/\D/', '', $request->account_number),
                'amount' => $request->amount,
                'date' => $request->date,
                'type_payment' => $request->type_payment,
                'code' => $request->code,
            ]);

            // Handle file upload with error handling
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                try {
                    $uploadedFile = $request->file('image');
                    $safeName = md5(uniqid(microtime(), true)) . '.' . ($uploadedFile->guessExtension() ?: 'jpg');
                    $payment->addMedia($uploadedFile)->usingFileName($safeName)->toMediaCollection('image');
                } catch (\Exception $e) {
                    \Log::error('Failed to upload payment image: ' . $e->getMessage());
                    // Continue execution even if image upload fails
                }
            }

            // Send notifications with error handling
            try {
                $format_date = date('d/m/Y', strtotime($payment->date));
                
                // Use web setting contact or fallback
                $no_target = $web_setting->contact_whatsapp ?? '6285601000270';
                $message = "*[Pembayaran]Menunggu Konfirmasi!*\nPembayaran peserta penerimaan mahasiswa baru untuk data sebagai berikut:\n*Kode Pembayaran:* $payment->code\n*Atas nama:* $payment->account_name\n*Tanggal:* $format_date";

                $data = [
                    'email' => $web_setting->contact_email ?? 'admin@example.com',
                    'name' => '[Pembayaran]Menunggu Konfirmasi',
                    'message' => "Pembayaran peserta penerimaan mahasiswa baru untuk data sebagai berikut:\nKode Pembayaran: $payment->code\nAtas nama: $payment->account_name\nTanggal: $format_date"
                ];

                // Dispatch jobs with error handling
                if ($web_setting && $web_setting->contact_email) {
                    try {
                        dispatch(new SendEmailJob($data));
                    } catch (\Exception $e) {
                        \Log::error('Failed to dispatch SendEmailJob: ' . $e->getMessage());
                    }
                }
                
                if ($no_target) {
                    try {
                        dispatch(new SendNotificationByWhatsApp($no_target, $message));
                    } catch (\Exception $e) {
                        \Log::error('Failed to dispatch SendNotificationByWhatsApp: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send payment notifications: ' . $e->getMessage());
                // Continue execution even if notifications fail
            }

            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Pembayaran berhasil diupload'
            ]);

            // Use route redirect instead of back() to avoid potential issues
            return redirect()->route('form.payment')->with('success', 'Pembayaran berhasil diupload');
            
        } catch (\Exception $e) {
            \Log::error('Payment store error: ' . $e->getMessage());
            
            session()->flash('alert', [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan pembayaran. Silakan coba lagi.'
            ]);
            
            return redirect()->route('form.payment')->withInput()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan pembayaran']);
        }
    }

    public function userDestroy(string $id): RedirectResponse
    {
        // $payment = Payment::find($id);
        $userPayment = Auth::user()->payments()->where('id', $id)->first();
        if ($userPayment && $userPayment->status !== 'approved') {
            $userPayment->delete();
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Pembayaran berhasil dihapus'
            ]);
        }
        return Redirect::back();
    }
}
