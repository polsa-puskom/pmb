<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendNotificationByWhatsApp;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Notifications\Candidate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::withCount(['applications', 'approvedApplications'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Admin/Scholarships/Index', [
            'scholarships' => $scholarships
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Scholarships/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'requirements' => 'nullable|array',
            'type' => 'required|in:full,partial,monthly',
            'status' => 'required|in:active,inactive,closed',
            'sponsor' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
            'is_kip' => 'nullable|boolean',
        ]);

        Scholarship::create($validated);

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil dibuat!');
    }

    public function show(Scholarship $scholarship)
    {
        $scholarship->load(['applications.user', 'applications.reviewer']);
        
        return Inertia::render('Admin/Scholarships/Show', [
            'scholarship' => $scholarship
        ]);
    }

    public function edit(Scholarship $scholarship)
    {
        return Inertia::render('Admin/Scholarships/Edit', [
            'scholarship' => $scholarship
        ]);
    }

    public function update(Request $request, Scholarship $scholarship)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'amount' => 'nullable|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'requirements' => 'nullable|array',
            'type' => 'required|in:full,partial,monthly',
            'status' => 'required|in:active,inactive,closed',
            'sponsor' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
            'is_kip' => 'nullable|boolean',
        ]);

        $scholarship->update($validated);

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil diupdate!');
    }

    public function destroy(Scholarship $scholarship)
    {
        $scholarship->delete();

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil dihapus!');
    }

    public function applications()
    {
        $applications = ScholarshipApplication::with(['user', 'scholarship.scholarshipRequirements', 'reviewer'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->through(function ($application) {
                // Convert document paths to full URLs
                $documents = $application->documents ?? [];
                $documentsWithUrls = [];
                
                foreach ($documents as $key => $path) {
                    if ($path) {
                        // Convert relative path to full URL
                        $documentsWithUrls[$key] = asset('storage/' . $path);
                    }
                }
                
                $application->documents = $documentsWithUrls;
                
                // Add KIP data flag
                $application->is_kip_scholarship = $application->scholarship->is_kip ?? false;
                
                return $application;
            });

        return Inertia::render('Admin/Scholarships/Applications', [
            'applications' => $applications
        ]);
    }

    public function updateApplicationStatus(Request $request, ScholarshipApplication $application)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,interview',
            'admin_notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        // Send notification to user based on status
        $statusMessages = [
            'approved' => 'Selamat! Pengajuan beasiswa ' . $application->scholarship->name . ' Anda telah disetujui.',
            'rejected' => 'Maaf, pengajuan beasiswa ' . $application->scholarship->name . ' Anda ditolak.' . ($validated['admin_notes'] ? ' Catatan: ' . $validated['admin_notes'] : ''),
            'interview' => 'Anda dijadwalkan untuk wawancara beasiswa ' . $application->scholarship->name . '. Silahkan cek detail lebih lanjut.',
            'pending' => 'Status pengajuan beasiswa ' . $application->scholarship->name . ' Anda sedang dalam proses review.',
        ];

        if (isset($statusMessages[$validated['status']])) {
            $message = $statusMessages[$validated['status']];
            try {
                // Notif in-app
                $application->user->notify(
                    new Candidate('Beasiswa', $message)
                );

                // Notif WhatsApp
                $phone = $application->user->phone;
                if ($phone) {
                    dispatch(new SendNotificationByWhatsApp(
                        $phone,
                        "*Notifikasi Beasiswa*\n" . $message . "\n\n~PMB Politeknik Sawunggalih Aji"
                    ));
                }
            } catch (\Exception $e) {
                \Log::error('Failed to send scholarship notification: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Status aplikasi berhasil diupdate!');
    }

    public function downloadDocument(ScholarshipApplication $application, $document)
    {
        // Check if user has permission to access this application's documents
        if (!auth()->user()->hasAnyRole(['admin', 'panitia'])) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses dokumen ini');
        }

        // Validate document type - allow both legacy and requirement-based documents
        $allowedDocuments = ['transcript', 'family_card', 'income_certificate', 'achievement_certificate'];
        $isRequirementDocument = preg_match('/^requirement_\d+$/', $document);
        
        if (!in_array($document, $allowedDocuments) && !$isRequirementDocument) {
            abort(404, 'Dokumen tidak ditemukan atau tidak valid');
        }

        // Get document path from application
        $documents = $application->documents;
        
        if (!isset($documents[$document]) || !$documents[$document]) {
            abort(404, 'Dokumen tidak tersedia untuk aplikasi ini');
        }

        $filePath = storage_path('app/public/' . $documents[$document]);
        
        if (!file_exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan di server');
        }

        // Generate appropriate filename
        $documentNames = [
            'transcript' => 'Transkrip_Nilai',
            'family_card' => 'Kartu_Keluarga',
            'income_certificate' => 'Surat_Keterangan_Penghasilan',
            'achievement_certificate' => 'Sertifikat_Prestasi'
        ];

        // Handle requirement-based documents
        if ($isRequirementDocument) {
            $requirementId = str_replace('requirement_', '', $document);
            $application->load('scholarship.scholarshipRequirements');
            $requirement = $application->scholarship->scholarshipRequirements->firstWhere('id', $requirementId);
            $fileName = ($requirement ? $requirement->name : 'Document') . '_' . $application->user->name . '_' . $application->id . '.' . pathinfo($filePath, PATHINFO_EXTENSION);
        } else {
            $fileName = $documentNames[$document] . '_' . $application->user->name . '_' . $application->id . '.' . pathinfo($filePath, PATHINFO_EXTENSION);
        }

        return response()->download($filePath, $fileName);
    }

    public function previewDocument(ScholarshipApplication $application, $document)
    {
        // Check if user has permission to access this application's documents
        if (!auth()->user()->hasAnyRole(['admin', 'panitia'])) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses dokumen ini');
        }

        // Validate document type - allow both legacy and requirement-based documents
        $allowedDocuments = ['transcript', 'family_card', 'income_certificate', 'achievement_certificate'];
        $isRequirementDocument = preg_match('/^requirement_\d+$/', $document);
        
        if (!in_array($document, $allowedDocuments) && !$isRequirementDocument) {
            abort(404, 'Dokumen tidak ditemukan atau tidak valid');
        }

        // Get document path from application
        $documents = $application->documents;
        
        if (!isset($documents[$document]) || !$documents[$document]) {
            abort(404, 'Dokumen tidak tersedia untuk aplikasi ini');
        }

        $filePath = storage_path('app/public/' . $documents[$document]);
        
        if (!file_exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan di server');
        }

        // Get file mime type
        $mimeType = mime_content_type($filePath);
        
        // Return file for preview (inline display)
        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline'
        ]);
    }

    public function deleteApplication(ScholarshipApplication $application)
    {
        // Delete uploaded files if they exist
        if ($application->documents) {
            foreach ($application->documents as $document) {
                $filePath = storage_path('app/public/' . $document);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        // Delete the application
        $application->delete();

        return redirect()
            ->route('admin.scholarship-applications')
            ->with('success', 'Aplikasi beasiswa berhasil dihapus.');
    }
}
