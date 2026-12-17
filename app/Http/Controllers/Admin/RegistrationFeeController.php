<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistrationFee;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RegistrationFeeController extends Controller
{
    public function index()
    {
        $registrationFees = RegistrationFee::with('prodi')
            ->orderBy('program_name')
            ->paginate(10)
            ->through(function ($fee) {
                return [
                    'id' => $fee->id,
                    'prodi_id' => $fee->prodi_id,
                    'program_name' => $fee->program_name,
                    'program_code' => $fee->program_code,
                    'total_fee' => $fee->total_fee,
                    'formatted_total_fee' => $fee->formatted_total_fee,
                    'allow_installments' => $fee->allow_installments,
                    'max_installments' => $fee->max_installments,
                    'down_payment' => $fee->down_payment,
                    'formatted_down_payment' => $fee->formatted_down_payment,
                    'formatted_installment_amount' => $fee->formatted_installment_amount,
                    'description' => $fee->description,
                    'is_active' => $fee->is_active,
                    'created_at' => $fee->created_at,
                    'updated_at' => $fee->updated_at,
                    'prodi' => $fee->prodi ? [
                        'id' => $fee->prodi->id,
                        'nama_prodi' => $fee->prodi->nama_prodi,
                        'jenjang' => $fee->prodi->jenjang,
                        'kode_jurusan' => $fee->prodi->kode_jurusan,
                    ] : null,
                ];
            });

        return Inertia::render('Admin/RegistrationFees/Index', [
            'registrationFees' => $registrationFees
        ]);
    }

    public function create()
    {
        $prodis = Prodi::orderBy('nama_prodi')->get(['id', 'nama_prodi', 'jenjang', 'kode_jurusan']);
        
        return Inertia::render('Admin/RegistrationFees/Create', [
            'prodis' => $prodis
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'prodi_id' => 'nullable|exists:prodi,id',
            'program_name' => 'required_without:prodi_id|string|max:255',
            'program_code' => 'nullable|string|max:50',
            'total_fee' => 'required|numeric|min:0',
            'allow_installments' => 'boolean',
            'max_installments' => 'required|integer|min:1|max:12',
            'down_payment' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Validate down payment doesn't exceed total fee
        if ($validated['down_payment'] && $validated['down_payment'] >= $validated['total_fee']) {
            return back()->withErrors(['down_payment' => 'Uang muka tidak boleh lebih besar atau sama dengan total biaya']);
        }

        // Check if registration fee already exists for this prodi
        if ($validated['prodi_id']) {
            $existing = RegistrationFee::where('prodi_id', $validated['prodi_id'])->first();
            if ($existing) {
                return back()->withErrors(['prodi_id' => 'Biaya registrasi untuk program studi ini sudah ada']);
            }
        }

        RegistrationFee::create($validated);

        return redirect()->route('admin.registration-fees.index')
            ->with('success', 'Biaya registrasi berhasil ditambahkan');
    }

    public function show(RegistrationFee $registrationFee)
    {
        return Inertia::render('Admin/RegistrationFees/Show', [
            'registrationFee' => [
                'id' => $registrationFee->id,
                'program_name' => $registrationFee->program_name,
                'program_code' => $registrationFee->program_code,
                'total_fee' => $registrationFee->total_fee,
                'formatted_total_fee' => $registrationFee->formatted_total_fee,
                'allow_installments' => $registrationFee->allow_installments,
                'max_installments' => $registrationFee->max_installments,
                'down_payment' => $registrationFee->down_payment,
                'formatted_down_payment' => $registrationFee->formatted_down_payment,
                'installment_amount' => $registrationFee->installment_amount,
                'formatted_installment_amount' => $registrationFee->formatted_installment_amount,
                'description' => $registrationFee->description,
                'is_active' => $registrationFee->is_active,
                'created_at' => $registrationFee->created_at,
                'updated_at' => $registrationFee->updated_at,
            ]
        ]);
    }

    public function edit(RegistrationFee $registrationFee)
    {
        $prodis = Prodi::orderBy('nama_prodi')->get(['id', 'nama_prodi', 'jenjang', 'kode_jurusan']);
        
        return Inertia::render('Admin/RegistrationFees/Edit', [
            'registrationFee' => $registrationFee->load('prodi'),
            'prodis' => $prodis
        ]);
    }

    public function update(Request $request, RegistrationFee $registrationFee)
    {
        $validated = $request->validate([
            'prodi_id' => 'nullable|exists:prodi,id',
            'program_name' => 'required_without:prodi_id|string|max:255',
            'program_code' => 'nullable|string|max:50',
            'total_fee' => 'required|numeric|min:0',
            'allow_installments' => 'boolean',
            'max_installments' => 'required|integer|min:1|max:12',
            'down_payment' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Validate down payment doesn't exceed total fee
        if ($validated['down_payment'] && $validated['down_payment'] >= $validated['total_fee']) {
            return back()->withErrors(['down_payment' => 'Uang muka tidak boleh lebih besar atau sama dengan total biaya']);
        }

        // Check if registration fee already exists for this prodi (excluding current record)
        if ($validated['prodi_id']) {
            $existing = RegistrationFee::where('prodi_id', $validated['prodi_id'])
                ->where('id', '!=', $registrationFee->id)
                ->first();
            if ($existing) {
                return back()->withErrors(['prodi_id' => 'Biaya registrasi untuk program studi ini sudah ada']);
            }
        }

        $registrationFee->update($validated);

        return redirect()->route('admin.registration-fees.index')
            ->with('success', 'Biaya registrasi berhasil diperbarui');
    }

    public function destroy(RegistrationFee $registrationFee)
    {
        $registrationFee->delete();

        return redirect()->route('admin.registration-fees.index')
            ->with('success', 'Biaya registrasi berhasil dihapus');
    }

    public function toggleStatus(RegistrationFee $registrationFee)
    {
        $registrationFee->update([
            'is_active' => !$registrationFee->is_active
        ]);

        $status = $registrationFee->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return back()->with('success', "Biaya registrasi berhasil {$status}");
    }
}