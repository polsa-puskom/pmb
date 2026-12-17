<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\WebSettingsRequest;
use App\Models\WebSettings;

class WebSettingController extends Controller
{
    public function index(): Response
    {
        // dd(WebSettings::first());

        return Inertia::render('Admin/WebSetting', [
            'webSettings' => WebSettings::first()
        ]);
    }

    public function update(WebSettingsRequest $request): RedirectResponse
    {


        $webSettings = WebSettings::first();

        $validateData = $request->validated();

        $updateData = [
            'name' => $validateData['name'] ?? null,
            'academic_year' => $validateData['academic_year'] ?? null,
            'title_home' => $validateData['title_home'] ?? null,
            'title_dashboard' => $validateData['title_dashboard'] ?? null,
            'institution_short_name' => $validateData['institution_short_name'] ?? null,
            'institution_synopsis' => $validateData['institution_synopsis'] ?? null,
            'institution_vision_mission' => $validateData['institution_vision_mission'] ?? null,
            'institution_history' => $validateData['institution_history'] ?? null,
            'title_exam' => $validateData['title_exam'] ?? null,
            'footer' => $validateData['footer'] ?? null,
            'payment_bank' => $validateData['payment_bank'] ?? null,
            'payment_account' => $validateData['payment_account'] ?? null,
            'payment_name' => $validateData['payment_name'] ?? null,
            'contact_telp' => $validateData['contact_telp'] ?? null,
            'contact_email' => $validateData['contact_email'] ?? null,
            'contact_fax' => $validateData['contact_fax'] ?? null,
            'contact_address' => $validateData['contact_address'] ?? null,
            'contact_maps' => $validateData['contact_maps'] ?? null,
            'contact_facebook' => $validateData['contact_facebook'] ?? null,
            'contact_whatsapp' => $validateData['contact_whatsapp'] ?? null,
            'contact_instagram' => $validateData['contact_instagram'] ?? null,
            'contact_twitter' => $validateData['contact_twitter'] ?? null,
            'contact_youtube' => $validateData['contact_youtube'] ?? null,
            'link_univ' => $validateData['link_univ'] ?? null,
            'study_programs' => $validateData['study_programs'] ?? [],
            'acceptance_letter_content' => $validateData['acceptance_letter_content'] ?? null,
            'kip_letter_content' => $validateData['kip_letter_content'] ?? null,
            'acceptance_letter_director_name' => $validateData['acceptance_letter_director_name'] ?? null,
            'acceptance_letter_director_title' => $validateData['acceptance_letter_director_title'] ?? null,
            'kip_letter_manager_name' => $validateData['kip_letter_manager_name'] ?? null,
            'kip_letter_manager_nuptk' => $validateData['kip_letter_manager_nuptk'] ?? null,
            'kip_letter_city' => $validateData['kip_letter_city'] ?? null,
        ];

        if ($request->hasFile('path_brosur') && $request->file('path_brosur')->isValid()) {
            $f = $request->file('path_brosur');
            $safe = 'brosur_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $webSettings->clearMediaCollection('brosur');
            $webSettings->addMedia($f)->usingFileName($safe)->toMediaCollection('brosur');
        }

        if ($request->hasFile('path_rincian_harga') && $request->file('path_rincian_harga')->isValid()) {
            $f = $request->file('path_rincian_harga');
            $safe = 'rincian_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $webSettings->addMedia($f)->usingFileName($safe)->toMediaCollection('path_rincian_harga');
        }

        $webSettings->update($updateData);

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Berhasil menyimpan data'
        ]);

        return redirect()->back();
    }

    public function updateStudyPrograms(Request $request): RedirectResponse
    {
        $request->validate([
            'study_programs' => ['nullable', 'array'],
            'study_programs.*.name' => ['required', 'string'],
            'study_programs.*.degree' => ['nullable', 'string'],
            'study_programs.*.description' => ['nullable', 'string'],
            'study_programs.*.icon' => ['nullable', 'string'],
            'study_programs.*.color' => ['nullable', 'string'],
        ]);

        WebSettings::first()->update([
            'study_programs' => $request->input('study_programs', []),
        ]);

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Program studi berhasil disimpan'
        ]);

        return redirect()->back();
    }

    public function backup(): RedirectResponse
    {
        Artisan::call('backup:run');

        $output = Artisan::output();

        session()->flash('alert', [
            'type' => 'success',
            'message' => 'Backup database berhasil dilakukan'
        ]);

        return redirect()->back();
    }
}
