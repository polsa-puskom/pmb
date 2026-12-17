<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Wave;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Import Request
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // Import Storage

class DaftarPesertaContoller extends Controller
{

    protected $tahun_akademik;

    public function index()
    {
        // Show all participants who have submitted their form (including those who haven't paid yet)
        $peserta = User::with(['getForm.kelas', 'getForm.prodi', 'getForm.wave', 'registrationPayment', 'scholarshipApplications.scholarship'])
            ->whereHas('getForm', function ($query) {
                $query->whereNotNull('wave_id')
                    ->whereNotNull('option_id');
            })
            ->latest()
            ->get();

        $wave = Wave::select('tahun_akademik')
            ->distinct()
            ->get();

        return Inertia::render('Admin/DaftarPeserta', [
            'peserta' => $peserta,
            'wave' => $wave
        ]);
    }

    /**
     * [BARU] Method untuk mengambil data detail seorang peserta.
     * Method ini akan dipanggil oleh Axios dari frontend.
     *
     * @param \App\Models\User $peserta
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $peserta)
    {
        // Load relasi yang diperlukan
        $peserta->load(['payments', 'getForm.kelas', 'getForm.prodi', 'getForm.wave']);

        // Ambil form yang sudah di-load
        $form = $peserta->getForm;

        if ($form) {
            // Tambahkan URL media dari setiap koleksi
            $form->ktp_url = $form->getFirstMediaUrl('ktp');
            $form->foto_url = $form->getFirstMediaUrl('foto');
            $form->ijazah_url = $form->getFirstMediaUrl('ijazah');
            $form->kk_url = $form->getFirstMediaUrl('kartu_keluarga');
        }

        return response()->json($peserta);
    }



    public function laporanAll()
    {
        // Ambil mahasiswa yang sudah diterima (baik reguler maupun beasiswa)
        $peserta = User::with(['getForm.kelas', 'getForm.prodi', 'getForm.wave', 'registrationPayment', 'scholarshipApplications.scholarship'])
            ->where(function ($query) {
                // Mahasiswa reguler yang sudah lunas pembayaran registrasi
                $query->whereHas('registrationPayment', function ($subQuery) {
                    $subQuery->where('status', 'completed')
                        ->where('remaining_amount', '<=', 0);
                })
                // ATAU mahasiswa beasiswa yang sudah disetujui (termasuk KIP)
                ->orWhereHas('scholarshipApplications', function ($subQuery) {
                    $subQuery->where('status', 'approved');
                });
            })
            ->where(function ($query) {
                // Harus punya form ATAU punya scholarship application yang approved
                $query->whereHas('getForm', function ($subQuery) {
                    $subQuery->whereNotNull('wave_id')
                        ->whereNotNull('option_id');
                })
                ->orWhereHas('scholarshipApplications', function ($subQuery) {
                    $subQuery->where('status', 'approved');
                });
            })
            ->distinct() // Prevent duplicates
            ->latest()
            ->get()
            ->unique('id'); // Remove any remaining duplicates by user ID



        $wave = Wave::select('tahun_akademik')
            ->distinct()
            ->get();

        return Inertia::render('Admin/DaftarPeserta', [
            'peserta' => $peserta,
            'wave' => $wave
        ]);
    }

    public function destroy(User $peserta)
    {
        if ($peserta->getForm) {
            $peserta->getForm()->delete();
        }

        $peserta->payments()->delete();
        $peserta->delete();

        return Redirect::back()->with('success', 'Data peserta berhasil dihapus.');
    }
}
