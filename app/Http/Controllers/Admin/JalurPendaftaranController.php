<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JalurPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;

class JalurPendaftaranController extends Controller
{
    public function index(): Response
    {
        $jalur = JalurPendaftaran::orderBy('urutan')->get();

        return Inertia::render('Admin/JalurPendaftaran', [
            'jalurList' => $jalur,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:255',
            'slug'         => 'nullable|string|max:100',
            'warna'        => 'nullable|string|max:255',
            'deskripsi'    => 'nullable|string',
            'persyaratan'  => 'nullable|array',
            'is_active'    => 'boolean',
            'urutan'       => 'integer',
        ]);

        $validated['slug'] = $validated['slug']
            ? Str::slug($validated['slug'])
            : Str::slug($validated['nama']);

        JalurPendaftaran::create($validated);

        return redirect()->back()->with('success', 'Jalur pendaftaran berhasil ditambahkan');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:255',
            'slug'         => 'nullable|string|max:100',
            'warna'        => 'nullable|string|max:255',
            'deskripsi'    => 'nullable|string',
            'persyaratan'  => 'nullable|array',
            'is_active'    => 'boolean',
            'urutan'       => 'integer',
        ]);

        $validated['slug'] = $validated['slug']
            ? Str::slug($validated['slug'])
            : Str::slug($validated['nama']);

        JalurPendaftaran::findOrFail($id)->update($validated);

        return redirect()->back()->with('success', 'Jalur pendaftaran berhasil diupdate');
    }

    public function destroy($id): RedirectResponse
    {
        JalurPendaftaran::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Jalur pendaftaran berhasil dihapus');
    }
}
