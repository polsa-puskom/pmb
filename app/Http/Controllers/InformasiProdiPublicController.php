<?php

namespace App\Http\Controllers;

use App\Models\InformasiProdi;
use Inertia\Inertia;
use Inertia\Response;

class InformasiProdiPublicController extends Controller
{
    public function index(): Response
    {
        $prodi = InformasiProdi::where('is_active', true)->latest()->get()->map(function ($item) {
            $item->foto_url = $item->getFirstMediaUrl('foto');
            return $item;
        });

        return Inertia::render('InformasiProdi/Index', [
            'prodi' => $prodi,
        ]);
    }

    public function show($id): Response
    {
        $prodi = InformasiProdi::where('is_active', true)->findOrFail($id);
        $prodi->foto_url = $prodi->getFirstMediaUrl('foto');

        return Inertia::render('InformasiProdi/Show', [
            'prodi' => $prodi,
        ]);
    }
}
