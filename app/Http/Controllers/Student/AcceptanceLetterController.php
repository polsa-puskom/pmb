<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AcceptanceLetterController extends Controller
{
    /**
     * Student views their own acceptance letter.
     */
    public function show(Request $request)
    {
        $user = $request->user()->load(['getForm.prodi', 'registrationPayment.registrationFee']);
        $form = $user->getForm;

        if (!$form || $form->end_status !== 'approved') {
            abort(403, 'Surat penerimaan belum tersedia.');
        }

        return $this->renderLetter($user);
    }

    /**
     * Admin views acceptance letter for any student.
     */
    public function adminShow(User $user)
    {
        $user->load(['getForm.prodi', 'registrationPayment.registrationFee']);
        $form = $user->getForm;

        if (!$form) {
            abort(404, 'Data formulir tidak ditemukan.');
        }

        return $this->renderLetter($user);
    }

    private function renderLetter(User $user)
    {
        $form = $user->getForm;
        $prodi = $form?->prodi;
        $registrationPayment = $user->registrationPayment;
        $webSettings = WebSettings::first();
        $academicYear = $webSettings?->academic_year ?? '2025/2026';

        // Hitung nomor urut: berapa user dengan end_status approved yang form-nya dibuat <= form user ini
        $sequenceNumber = \App\Models\Form::where('end_status', 'approved')
            ->where('id', '<=', $form->id)
            ->count();

        $romanMonths = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $letterNumber = str_pad($sequenceNumber, 3, '0', STR_PAD_LEFT)
            . '/PMB/' . $romanMonths[now()->month - 1] . '/' . now()->year;

        return Inertia::render('Student/AcceptanceLetter', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'form' => $form,
            'prodi' => $prodi,
            'registrationPayment' => $registrationPayment,
            'webSettings' => $webSettings,
            'academic_year' => $academicYear,
            'tanggal' => now()->locale('id')->isoFormat('D MMMM YYYY'),
            'letter_number' => $letterNumber,
            'letter_content' => $webSettings?->acceptance_letter_content,
            'director_name' => $webSettings?->acceptance_letter_director_name ?? 'Supriono, S.E, M.,Si,.AK,.C,FA.',
            'director_title' => $webSettings?->acceptance_letter_director_title ?? 'Direktur',
            'city' => $webSettings?->kip_letter_city ?? 'Purworejo',
        ]);
    }
}
