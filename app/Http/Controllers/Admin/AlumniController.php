<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class AlumniController extends Controller
{
    public function index(): Response
    {
        $alumni = Alumni::latest()->get()->map(function ($item) {
            $item->foto_url = $item->getFirstMediaUrl('foto');
            return $item;
        });

        return Inertia::render('Admin/Alumni', [
            'alumni' => $alumni,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'prodi'       => 'nullable|string|max:255',
            'tahun_lulus' => 'nullable|string|max:10',
            'karir'       => 'nullable|string|max:255',
            'perusahaan'  => 'nullable|string|max:255',
            'testimoni'   => 'nullable|string',
            'is_active'   => 'boolean',
            'foto'        => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:3000'],
        ]);

        $alumni = Alumni::create($validated);

        if ($request->hasFile('foto')) {
            $f = $request->file('foto');
            $safeName = 'alumni_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $alumni->addMedia($f)->usingFileName($safeName)->toMediaCollection('foto');
        }

        return redirect()->back()->with('success', 'Alumni berhasil ditambahkan');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'prodi'       => 'nullable|string|max:255',
            'tahun_lulus' => 'nullable|string|max:10',
            'karir'       => 'nullable|string|max:255',
            'perusahaan'  => 'nullable|string|max:255',
            'testimoni'   => 'nullable|string',
            'is_active'   => 'boolean',
            'foto'        => 'nullable|image|max:3000',
        ]);

        $alumni = Alumni::findOrFail($id);
        $alumni->update($validated);

        if ($request->hasFile('foto')) {
            $alumni->clearMediaCollection('foto');
            $f = $request->file('foto');
            $safeName = 'alumni_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'jpg');
            $alumni->addMedia($f)->usingFileName($safeName)->toMediaCollection('foto');
        }

        return redirect()->back()->with('success', 'Alumni berhasil diupdate');
    }

    public function destroy($id): RedirectResponse
    {
        $alumni = Alumni::findOrFail($id);
        $alumni->clearMediaCollection('foto');
        $alumni->delete();

        return redirect()->back()->with('success', 'Alumni berhasil dihapus');
    }
}
