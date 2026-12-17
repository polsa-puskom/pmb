<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformasiProdi;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class InformasiProdiController extends Controller
{
    public function index(): Response
    {
        $informasiProdi = InformasiProdi::latest()->get()->map(function ($item) {
            $item->foto_url = $item->getFirstMediaUrl('foto');
            return $item;
        });

        return Inertia::render('Admin/InformasiProdi', [
            'informasiProdi' => $informasiProdi,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'jenjang' => 'nullable|string|max:255',
            'akreditasi' => 'nullable|string|max:255',
            'fakultas' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'prospek_karir' => 'nullable|array',
            'keunggulan' => 'nullable|array',
            'fasilitas' => 'nullable|array',
            'is_active' => 'boolean',
            'foto' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:5000'],
        ]);

        $informasiProdi = InformasiProdi::create($validated);

        if ($request->hasFile('foto')) {
            $f = $request->file('foto');
            $safeName = 'prodi_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $informasiProdi->addMedia($f)->usingFileName($safeName)->toMediaCollection('foto');
        }

        return redirect()->back()->with('success', 'Informasi prodi berhasil ditambahkan');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:255',
            'jenjang' => 'nullable|string|max:255',
            'akreditasi' => 'nullable|string|max:255',
            'fakultas' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'prospek_karir' => 'nullable|array',
            'keunggulan' => 'nullable|array',
            'fasilitas' => 'nullable|array',
            'is_active' => 'boolean',
            'foto' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:5000'],
        ]);

        $informasiProdi = InformasiProdi::findOrFail($id);
        $informasiProdi->update($validated);

        if ($request->hasFile('foto')) {
            $informasiProdi->clearMediaCollection('foto');
            $f = $request->file('foto');
            $safeName = 'prodi_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $informasiProdi->addMedia($f)->usingFileName($safeName)->toMediaCollection('foto');
        }

        return redirect()->back()->with('success', 'Informasi prodi berhasil diupdate');
    }

    public function destroy($id): RedirectResponse
    {
        $informasiProdi = InformasiProdi::findOrFail($id);
        $informasiProdi->clearMediaCollection('foto');
        $informasiProdi->delete();

        return redirect()->back()->with('success', 'Informasi prodi berhasil dihapus');
    }
}
