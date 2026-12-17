<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\DocumentRequest;
use App\Models\User;

class DocumentsController extends Controller
{
    public function index(): Response|RedirectResponse
    {
        $user = auth()->user();
        $form = $user->getForm;
        
        // If no form exists, redirect to submission
        if (!$form) {
            return Redirect::route('form.submission');
        }
        
        return Inertia::render('Documents/Index', [
            'ktp' => $form->getFirstMedia('ktp')?->getUrl() ?? null,
            'foto' => $form->getFirstMedia('foto')?->getUrl() ?? null,
            'ijazah' => $form->getFirstMedia('ijazah')?->getUrl() ?? null,
            'kartu_keluarga' => $form->getFirstMedia('kartu_keluarga')?->getUrl() ?? null,
        ]);
    }

    public function update(DocumentRequest $request): RedirectResponse
    {
        $form = auth()->user()->getForm;

        if ($request->hasFile('ktp') && $request->file('ktp')->isValid()) {
            $f = $request->file('ktp');
            $form->addMedia($f)->usingFileName('ktp_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg'))->toMediaCollection('ktp');
        }

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $f = $request->file('foto');
            $form->addMedia($f)->usingFileName('foto_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg'))->toMediaCollection('foto');
        }

        if ($request->hasFile('ijazah') && $request->file('ijazah')->isValid()) {
            $f = $request->file('ijazah');
            $form->addMedia($f)->usingFileName('ijazah_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'pdf'))->toMediaCollection('ijazah');
        }

        if ($request->hasFile('kartu_keluarga') && $request->file('kartu_keluarga')->isValid()) {
            $f = $request->file('kartu_keluarga');
            $form->addMedia($f)->usingFileName('kk_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'pdf'))->toMediaCollection('kartu_keluarga');
        }

        return Redirect::route('documents.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = auth()->user();
        
        // Check if user has approved scholarship
        $hasApprovedScholarship = $user->scholarshipApplications()
            ->where('status', 'approved')
            ->exists();
            
        if (!$user->getForm || (!$user->getForm->is_paid_registration && !$hasApprovedScholarship)) {
            return Redirect::route('form.submission');
        }
        $documents = $user->getForm->documents;
        $documents->update([
            $request->name => null
        ]);

        return Redirect::route('documents.index');
    }
}
