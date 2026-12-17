<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partnership;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class PartnershipController extends Controller
{
    public function index()
    {
        $partnerships = Partnership::ordered()
            ->get()
            ->map(function ($partnership) {
                return [
                    'id' => $partnership->id,
                    'name' => $partnership->name,
                    'is_active' => $partnership->is_active,
                    'order' => $partnership->order,
                    'logo_url' => $partnership->getFirstMediaUrl('logo'),
                    'created_at' => $partnership->created_at->format('d/m/Y H:i'),
                ];
            });

        return Inertia::render('Admin/Partnerships/Index', [
            'partnerships' => $partnerships
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Partnerships/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => ['required', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:2048'],
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        $partnership = Partnership::create([
            'name' => $request->name,
            'is_active' => $request->boolean('is_active', true),
            'order' => $request->integer('order', 0),
        ]);

        if ($request->hasFile('logo')) {
            $f = $request->file('logo');
            $partnership->addMedia($f)->usingFileName('partner_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'png'))->toMediaCollection('logo');
        }

        return redirect()->route('admin.partnerships.index')
            ->with('success', 'Mitra kerjasama berhasil ditambahkan!');
    }

    public function show(Partnership $partnership)
    {
        return response()->json([
            'id' => $partnership->id,
            'name' => $partnership->name,
            'is_active' => $partnership->is_active,
            'order' => $partnership->order,
            'logo_url' => $partnership->getFirstMediaUrl('logo'),
        ]);
    }

    public function edit(Partnership $partnership)
    {
        return Inertia::render('Admin/Partnerships/Edit', [
            'partnership' => [
                'id' => $partnership->id,
                'name' => $partnership->name,
                'is_active' => $partnership->is_active,
                'order' => $partnership->order,
                'logo_url' => $partnership->getFirstMediaUrl('logo'),
            ]
        ]);
    }

    public function update(Request $request, Partnership $partnership)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'extensions:jpeg,png,jpg', 'max:2048'],
            'is_active' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        $partnership->update([
            'name' => $request->name,
            'is_active' => $request->boolean('is_active', true),
            'order' => $request->integer('order', 0),
        ]);

        if ($request->hasFile('logo')) {
            $partnership->clearMediaCollection('logo');
            $f = $request->file('logo');
            $partnership->addMedia($f)->usingFileName('partner_' . md5(uniqid(microtime(), true)) . '.' . ($f->guessExtension() ?: 'png'))->toMediaCollection('logo');
        }

        return redirect()->route('admin.partnerships.index')
            ->with('success', 'Mitra kerjasama berhasil diperbarui!');
    }

    public function destroy(Partnership $partnership)
    {
        $partnership->clearMediaCollection('logo');
        $partnership->delete();

        return redirect()->route('admin.partnerships.index')
            ->with('success', 'Mitra kerjasama berhasil dihapus!');
    }
}
