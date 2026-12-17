<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LetterSettingController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/LetterSetting', [
            'webSettings' => WebSettings::first()
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'acceptance_letter_content'       => ['nullable', 'string'],
            'acceptance_letter_director_name' => ['nullable', 'string', 'max:255'],
            'acceptance_letter_director_title'=> ['nullable', 'string', 'max:255'],
            'kip_letter_content'              => ['nullable', 'string'],
            'kip_letter_manager_name'         => ['nullable', 'string', 'max:255'],
            'kip_letter_manager_nuptk'        => ['nullable', 'string', 'max:255'],
            'kip_letter_city'                 => ['nullable', 'string', 'max:100'],
        ]);

        WebSettings::first()->update($validated);

        session()->flash('alert', [
            'type'    => 'success',
            'message' => 'Pengaturan surat berhasil disimpan',
        ]);

        return redirect()->back();
    }
}
