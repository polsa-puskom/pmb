<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipRequirement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScholarshipRequirementController extends Controller
{
    public function index(Scholarship $scholarship)
    {
        $requirements = $scholarship->scholarshipRequirements()->orderBy('order')->get();
        
        return Inertia::render('Admin/Scholarships/Requirements/Index', [
            'scholarship' => $scholarship,
            'requirements' => $requirements
        ]);
    }

    public function create(Scholarship $scholarship)
    {
        return Inertia::render('Admin/Scholarships/Requirements/Create', [
            'scholarship' => $scholarship
        ]);
    }

    public function store(Request $request, Scholarship $scholarship)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'boolean',
            'file_types' => 'required|string',
            'max_size' => 'required|integer|min:1|max:10240',
            'order' => 'integer|min:0'
        ]);

        $validated['scholarship_id'] = $scholarship->id;
        
        // Auto set order if not provided
        if (!isset($validated['order'])) {
            $validated['order'] = $scholarship->scholarshipRequirements()->max('order') + 1;
        }

        ScholarshipRequirement::create($validated);

        return redirect()
            ->route('admin.scholarships.requirements.index', $scholarship)
            ->with('success', 'Dokumen persyaratan berhasil ditambahkan.');
    }

    public function edit(Scholarship $scholarship, ScholarshipRequirement $requirement)
    {
        return Inertia::render('Admin/Scholarships/Requirements/Edit', [
            'scholarship' => $scholarship,
            'requirement' => $requirement
        ]);
    }

    public function update(Request $request, Scholarship $scholarship, ScholarshipRequirement $requirement)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'boolean',
            'file_types' => 'required|string',
            'max_size' => 'required|integer|min:1|max:10240',
            'order' => 'integer|min:0'
        ]);

        $requirement->update($validated);

        return redirect()
            ->route('admin.scholarships.requirements.index', $scholarship)
            ->with('success', 'Dokumen persyaratan berhasil diperbarui.');
    }

    public function destroy(Scholarship $scholarship, ScholarshipRequirement $requirement)
    {
        $requirement->delete();

        return redirect()
            ->route('admin.scholarships.requirements.index', $scholarship)
            ->with('success', 'Dokumen persyaratan berhasil dihapus.');
    }
}
