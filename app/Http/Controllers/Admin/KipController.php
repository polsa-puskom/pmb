<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KipController extends Controller
{
    public function index()
    {
        $applications = ScholarshipApplication::with(['user', 'scholarship', 'reviewer', 'nimAssignedBy'])
            ->whereHas('scholarship', function ($query) {
                $query->where('is_kip', true);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/Kip/Index', [
            'applications' => $applications
        ]);
    }

    public function assignNim(Request $request, ScholarshipApplication $application)
    {
        // Validate that this is a KIP application
        if (!$application->scholarship->is_kip) {
            return redirect()->back()->with('error', 'Ini bukan aplikasi beasiswa KIP.');
        }

        $validated = $request->validate([
            'nim' => 'required|string|unique:scholarship_applications,nim,' . $application->id,
        ]);

        $application->update([
            'nim' => $validated['nim'],
            'nim_assigned_at' => now(),
            'nim_assigned_by' => auth()->id(),
        ]);

        // Also update the user's NIM
        $application->user->update([
            'nim' => $validated['nim']
        ]);

        return redirect()->back()->with('success', 'NIM berhasil diberikan kepada ' . $application->kip_nama);
    }

    public function updateNim(Request $request, ScholarshipApplication $application)
    {
        // Validate that this is a KIP application
        if (!$application->scholarship->is_kip) {
            return redirect()->back()->with('error', 'Ini bukan aplikasi beasiswa KIP.');
        }

        $validated = $request->validate([
            'nim' => 'required|string|unique:scholarship_applications,nim,' . $application->id,
        ]);

        $application->update([
            'nim' => $validated['nim'],
            'nim_assigned_at' => now(),
            'nim_assigned_by' => auth()->id(),
        ]);

        // Also update the user's NIM
        $application->user->update([
            'nim' => $validated['nim']
        ]);

        return redirect()->back()->with('success', 'NIM berhasil diupdate untuk ' . $application->kip_nama);
    }

    public function removeNim(ScholarshipApplication $application)
    {
        // Validate that this is a KIP application
        if (!$application->scholarship->is_kip) {
            return redirect()->back()->with('error', 'Ini bukan aplikasi beasiswa KIP.');
        }

        $application->update([
            'nim' => null,
            'nim_assigned_at' => null,
            'nim_assigned_by' => null,
        ]);

        // Also remove the user's NIM
        $application->user->update([
            'nim' => null
        ]);

        return redirect()->back()->with('success', 'NIM berhasil dihapus untuk ' . $application->kip_nama);
    }

    public function show(ScholarshipApplication $application)
    {
        // Validate that this is a KIP application
        if (!$application->scholarship->is_kip) {
            abort(404, 'Aplikasi KIP tidak ditemukan.');
        }

        $application->load(['user', 'scholarship', 'reviewer', 'nimAssignedBy']);

        return Inertia::render('Admin/Kip/Show', [
            'application' => $application
        ]);
    }
}