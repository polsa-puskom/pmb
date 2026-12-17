<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Payment;
use App\Jobs\SendEmailJob;
use Illuminate\Http\Request;
use App\Notifications\Candidate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Traits\EmailNotificationTrait;
use App\Jobs\SendEmailNotificationsJob;
use App\Jobs\SendNotificationByWhatsApp;
use Illuminate\Support\Facades\Redirect;
use App\Traits\WhatsappNotificationTrait;

class AdminPaymentController extends Controller
{

    use WhatsappNotificationTrait;

    public function index(): Response
    {
        $payment = Payment::with('user', 'media')->orderBy('created_at', 'desc')->paginate(10)->through(function ($item) {
            return [
                'id' => $item->id,
                'bank' => $item->bank,
                'account_name' => $item->account_name,
                'account_number' => $item->account_number,
                'amount' => $item->amount,
                'date' => $item->date,
                'image' => $item->getFirstMediaUrl('image'),
                'type_payment' => $item->type_payment,
                'code' => $item->code,
                'status' => $item->status,
                'note' => $item->note,
                'user' => $item->user->name,
                'prodi' => $item->user->getForm && $item->user->getForm->prodi 
                    ? $item->user->getForm->prodi->only('nama_prodi', 'biaya_registrasi', 'jenjang', 'kode_jurusan') 
                    : ['nama_prodi' => 'Belum diisi'],
            ];
        });
        // dd($payment);
        return Inertia::render('Admin/Payment', [
            'payment' => $payment
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        try {
            $payment = Payment::find($id);
            
            if (!$payment) {
                session()->flash('alert', [
                    'type' => 'error',
                    'message' => 'Pembayaran tidak ditemukan'
                ]);
                return redirect()->route('admin.payment');
            }

            $payment->status = $request->status;
            $payment->note = $request->note ?? null;
            $payment->save();

            $user = User::find($payment->user_id);
            $form = $user->getForm;

            if (!$form) {
                $form = new \App\Models\Form();
                $form->user_id = $user->id;
                $form->save();
            }

            if ($request->status === 'approved' && $payment->type_payment == 'form') {
                $form->is_paid_registration = $payment->created_at;

                try {
                    $no_target = $user->phone;
                    $message = "*Selamat!*\nPembayaran pendaftaran Anda telah diterima. Silahkan lengkapi data diri Anda untuk melanjutkan proses pendaftaran.\n\n~PMB Politeknik Sawunggalih Aji";

                    $data = [
                        'email' => $user->email,
                        'name' => 'Pembayaran',
                        'message' => 'Selamat, pembayaran Anda telah diterima. Silahkan lengkapi data diri Anda untuk melanjutkan proses pendaftaran.'
                    ];

                    // Send notifications with error handling
                    if ($user->email) {
                        dispatch(new SendEmailJob($data));
                    }

                    if ($no_target) {
                        dispatch(new SendNotificationByWhatsApp($no_target, $message));
                    }

                    $user->notify(
                        new Candidate(
                            'Pembayaran',
                            'Selamat, pembayaran pendaftaran Anda telah diterima. Silahkan lengkapi data diri Anda untuk melanjutkan proses pendaftaran.'
                        )
                    );
                } catch (\Exception $e) {
                    \Log::error('Failed to send payment approval notifications: ' . $e->getMessage());
                    // Continue execution even if notifications fail
                }

            } else if ($request->status === 'approved' && $payment->type_payment == 'registration') {

                DB::beginTransaction();

                try {
                    $code_prodi = '';
                    $code_entry_year = '';
                    $code_class = '';
                    $last_digits_nim = '001';

                    // Check kode prodi
                    $prodi = $form->prodi->kode_jurusan;
                    if (!$prodi) {
                        throw new Exception('Kode prodi tidak valid');
                    }
                    $code_prodi = $prodi;

                    // Check tahun masuk
                    $entry_year = $form->wave->tahun_akademik;
                    if (!$entry_year) {
                        throw new Exception('Tahun masuk tidak valid');
                    }
                    $code_entry_year = substr($entry_year, 2, 2);

                    // Check kelas pilihan
                    $class = $form->kelas->nama_kelas;
                    $code_class = $class == 'Reguler' ? '1' : '2';

                    // Ambil NIM terakhir dari database
                    $last_nim_record = DB::table('forms')
                        ->where('nim', 'like', $code_prodi . $code_entry_year . $code_class . '%')
                        ->orderBy('nim', 'desc')
                        ->first();

                    if ($last_nim_record) {
                        $last_digits_nim = str_pad((int)substr($last_nim_record->nim, -3) + 1, 3, '0', STR_PAD_LEFT);
                    }

                    // Buat NIM baru
                    $nim = $code_prodi . $code_entry_year . $code_class . $last_digits_nim;

                    // Set NIM ke form
                    $form->nim = $nim;
                    $form->is_paid_registration = $payment->created_at;
                    $form->save();

                    // Commit transaksi
                    DB::commit();

                    // Send notifications after successful DB operations
                    try {
                        $prodi_data = $form->prodi;
                        $no_target = $user->phone;
                        $message = "*Pembayaran Anda telah diterima!*\nSelamat Anda telah berhasil mendaftar sebagai mahasiswa Politeknik Sawunggalih Aji, data Anda sebagai berikut: \n\n*Nama Lengkap:* $user->name\n*NIM:* $form->nim\n*Prodi:* $prodi_data->nama_prodi \n\n ~PMB Politeknik Sawunggalih Aji";

                        $data = [
                            'email' => $user->email,
                            'name' => 'Pembayaran',
                            'message' => "Pembayaran Anda telah diterima!. Selamat Anda telah berhasil mendaftar sebagai mahasiswa Politeknik Sawunggalih Aji, berikut adalah data Anda: \n\nNama Lengkap: {$user->name}\nNIM: {$form->nim}\nProdi: {$prodi_data->nama_prodi}"
                        ];

                        if ($user->email) {
                            dispatch(new SendEmailJob($data));
                        }

                        if ($no_target) {
                            dispatch(new SendNotificationByWhatsApp($no_target, $message));
                        }

                        $user->notify(
                            new Candidate(
                                'Pembayaran',
                                "Pembayaran Anda telah diterima!. Selamat Anda telah berhasil mendaftar sebagai mahasiswa Politeknik Sawunggalih Aji, berikut adalah data Anda: \n\nNama Lengkap: {$user->name}\nNIM: {$form->nim}\nProdi: {$prodi_data->nama_prodi}"
                            )
                        );
                    } catch (\Exception $e) {
                        \Log::error('Failed to send registration notifications: ' . $e->getMessage());
                        // Continue execution even if notifications fail
                    }

                } catch (Exception $e) {
                    DB::rollBack();
                    \Log::error('Failed to process registration payment: ' . $e->getMessage());
                    
                    session()->flash('alert', [
                        'type' => 'error',
                        'message' => 'Terjadi kesalahan saat memproses pembayaran registrasi: ' . $e->getMessage()
                    ]);
                    
                    return redirect()->route('admin.payment');
                }

            } else if ($request->status === 'rejected' && ($payment->type_payment == 'form' || $payment->type_payment == 'registration')) {

                try {
                    $no_target = $user->phone;
                    $message = "Maaf, pembayaran Anda ditolak.\nSilahkan upload ulang bukti pembayaran!\n\n~PMB Politeknik Sawunggalih Aji";

                    $data = [
                        'email' => $user->email,
                        'name' => 'Pembayaran',
                        'message' => 'Maaf, pembayaran Anda ditolak. Silahkan upload ulang bukti pembayaran!'
                    ];

                    if ($no_target) {
                        dispatch(new SendNotificationByWhatsApp($no_target, $message));
                    }

                    if ($user->email) {
                        dispatch(new SendEmailJob($data));
                    }

                    $user->notify(
                        new Candidate(
                            'Pembayaran',
                            'Maaf, pembayaran Anda ditolak. Silahkan upload ulang bukti pembayaran!'
                        )
                    );
                } catch (\Exception $e) {
                    \Log::error('Failed to send payment rejection notifications: ' . $e->getMessage());
                    // Continue execution even if notifications fail
                }

                $form->is_paid_registration = null;
            }

            $form->save();

            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Pembayaran berhasil diubah'
            ]);

            return redirect()->route('admin.payment');

        } catch (\Exception $e) {
            \Log::error('Payment update error: ' . $e->getMessage());
            
            session()->flash('alert', [
                'type' => 'error',
                'message' => 'Terjadi kesalahan saat mengubah status pembayaran. Silakan coba lagi.'
            ]);
            
            return redirect()->route('admin.payment');
        }
    }

    public function destroy(string $id): RedirectResponse
    {
        $payment = Payment::find($id);
        $payment->delete();
        return Redirect::back();
    }
}
