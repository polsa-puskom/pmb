<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class FileManagerController extends Controller
{
    public function index()
    {
        $webSettings = WebSettings::first();
        
        return Inertia::render('Admin/FileManager/Index', [
            'webSettings' => $webSettings,
            'files' => [
                'brosur' => [
                    'name' => 'Brosur POLSA',
                    'description' => 'File brosur informasi program studi dan fasilitas kampus',
                    'current_file' => $webSettings?->getFirstMediaUrl('brosur'),
                    'type' => 'brosur'
                ],
                'rincian_biaya' => [
                    'name' => 'Rincian Biaya',
                    'description' => 'File rincian biaya pendaftaran dan kuliah',
                    'current_file' => $webSettings?->getFirstMediaUrl('rincian_biaya'),
                    'type' => 'rincian_biaya'
                ]
            ]
        ]);
    }

    public function uploadBrosur(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:10240'], // Max 10MB, support PDF and images
        ]);

        $webSettings = WebSettings::first();
        if (!$webSettings) {
            $webSettings = WebSettings::create([
                'institution_name' => 'POLSA',
                'institution_short_name' => 'POLSA',
            ]);
        }

        // Clear existing brosur
        $webSettings->clearMediaCollection('brosur');

        // Add new brosur
        $f = $request->file('file');
        $safe = 'brosur_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'pdf');
        $webSettings->addMedia($f)->usingFileName($safe)->toMediaCollection('brosur');

        return redirect()->back()->with('success', 'Brosur berhasil diupload!');
    }

    public function uploadRincianBiaya(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'extensions:pdf,jpg,jpeg,png', 'max:10240'], // Max 10MB, support PDF and images
        ]);

        $webSettings = WebSettings::first();
        if (!$webSettings) {
            $webSettings = WebSettings::create([
                'institution_name' => 'POLSA',
                'institution_short_name' => 'POLSA',
            ]);
        }

        // Clear existing rincian_biaya
        $webSettings->clearMediaCollection('rincian_biaya');

        // Add new rincian_biaya
        $f = $request->file('file');
        $safe = 'rincian_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'pdf');
        $webSettings->addMedia($f)->usingFileName($safe)->toMediaCollection('rincian_biaya');

        return redirect()->back()->with('success', 'Rincian biaya berhasil diupload!');
    }

    public function deleteFile(Request $request)
    {
        $request->validate([
            'type' => 'required|in:brosur,rincian_biaya'
        ]);

        $webSettings = WebSettings::first();
        if ($webSettings) {
            $webSettings->clearMediaCollection($request->type);
        }

        return redirect()->back()->with('success', 'File berhasil dihapus!');
    }

    public function downloadFile($type)
    {
        $webSettings = WebSettings::first();
        if (!$webSettings) {
            abort(404, 'File tidak ditemukan');
        }

        $media = $webSettings->getFirstMedia($type);
        if (!$media) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->download($media->getPath(), $media->name);
    }
}