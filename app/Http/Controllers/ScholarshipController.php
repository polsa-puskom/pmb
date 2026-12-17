<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::where('status', 'active')
            ->withCount(['applications', 'approvedApplications'])
            ->orderBy('created_at', 'desc')
            ->paginate(9);


        return Inertia::render('Scholarships/Index', [
            'scholarships' => $scholarships
        ]);
    }

    public function show(Scholarship $scholarship)
    {
        $scholarship->load(['applications', 'scholarshipRequirements']);
        
        // Check if current user has already applied
        $userApplication = null;
        if (auth()->check()) {
            $userApplication = ScholarshipApplication::where('scholarship_id', $scholarship->id)
                ->where('user_id', auth()->id())
                ->first();
        }

        return Inertia::render('Scholarships/Show', [
            'scholarship' => $scholarship,
            'userApplication' => $userApplication,
            'isKip' => $scholarship->is_kip
        ]);
    }

    public function apply(Scholarship $scholarship)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('message', 'Silakan login terlebih dahulu untuk mendaftar beasiswa.');
        }

        // Check if scholarship is still active and available
        if ($scholarship->status !== 'active') {
            return redirect()->back()->with('error', 'Beasiswa ini tidak aktif.');
        }

        if (now() > $scholarship->end_date) {
            return redirect()->back()->with('error', 'Periode pendaftaran beasiswa sudah berakhir.');
        }

        if ($scholarship->approvedApplications()->count() >= $scholarship->quota) {
            return redirect()->back()->with('error', 'Kuota beasiswa sudah penuh.');
        }

        // Check if user has already applied
        $existingApplication = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingApplication) {
            return redirect()->route('scholarships.show', $scholarship)->with('error', 'Anda sudah mendaftar beasiswa ini.');
        }

        $scholarship->load('scholarshipRequirements');

        
        return Inertia::render('Scholarships/Apply', [
            'scholarship' => $scholarship
        ]);
    }

    public function storeApplication(Request $request)
    {
        $scholarship = Scholarship::with('scholarshipRequirements')->findOrFail($request->scholarship_id);
        
        // Build dynamic validation rules
        $rules = [
            'scholarship_id' => 'required|exists:scholarships,id',
            'additional_info' => 'nullable|string',
        ];

        if ($scholarship->is_kip) {
            // KIP specific validation
            $rules['kip_registration_number'] = 'required|string';
            $rules['kip_nama'] = 'required|string';
            $rules['kip_jenjang'] = 'required|string';
            $rules['kip_prodi'] = 'required|string';
            $rules['kip_whatsapp'] = 'required|string';
        } else {
            // Regular scholarship validation
            $rules['motivation_letter'] = 'required|string';
            $rules['gpa'] = 'required|numeric|min:0|max:100';
            $rules['family_income'] = 'required|numeric|min:0';
        }

        // Add dynamic document validation based on scholarship requirements
        foreach ($scholarship->scholarshipRequirements as $requirement) {
            $fieldName = "documents.requirement_{$requirement->id}";
            $fileTypes = str_replace(',', ',', $requirement->file_types);
            $maxSize = $requirement->max_size; // in KB
            
            if ($requirement->is_required) {
                $rules[$fieldName] = "required|file|mimes:{$fileTypes}|extensions:{$fileTypes}|max:{$maxSize}";
            } else {
                $rules[$fieldName] = "nullable|file|mimes:{$fileTypes}|extensions:{$fileTypes}|max:{$maxSize}";
            }
        }

        // Validate legacy document fields if uploaded
        foreach (["transcript", "family_card", "income_certificate", "achievement_certificate"] as $legacyField) {
            $rules[$legacyField] = 'nullable|file|mimes:pdf,jpg,jpeg,png|extensions:pdf,jpg,jpeg,png|max:5120';
        }

        $validated = $request->validate($rules);

        // $scholarship already loaded above

        // Double check eligibility
        if ($scholarship->status !== 'active' || 
            now() > $scholarship->end_date || 
            $scholarship->approvedApplications()->count() >= $scholarship->quota) {
            return redirect()->back()->with('error', 'Beasiswa tidak tersedia untuk pendaftaran.');
        }

        // Check if user has already applied
        $existingApplication = ScholarshipApplication::where('scholarship_id', $scholarship->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingApplication) {
            return redirect()->route('scholarships.show', $scholarship)->with('error', 'Anda sudah mendaftar beasiswa ini.');
        }

        // Handle file uploads
        $documents = [];

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $documentKey => $file) {
                if ($file) {
                    $documents[$documentKey] = $file->store('scholarship-documents/' . auth()->id(), 'public');
                }
            }
        }

        // Support legacy document fields submitted outside the documents array
        foreach (["transcript", "family_card", "income_certificate", "achievement_certificate"] as $legacyField) {
            if ($request->hasFile($legacyField)) {
                $documents[$legacyField] = $request->file($legacyField)->store(
                    'scholarship-documents/' . auth()->id(),
                    'public'
                );
            }
        }

        // Create application
        $applicationData = [
            'user_id' => auth()->id(),
            'scholarship_id' => $validated['scholarship_id'],
            'documents' => $documents,
            'additional_info' => $validated['additional_info'] ?? null,
            'status' => 'pending',
            'applied_at' => now(),
        ];

        if ($scholarship->is_kip) {
            // Add KIP specific data
            $applicationData['kip_registration_number'] = $validated['kip_registration_number'];
            $applicationData['kip_nama'] = $validated['kip_nama'];
            $applicationData['kip_jenjang'] = $validated['kip_jenjang'];
            $applicationData['kip_prodi'] = $validated['kip_prodi'];
            $applicationData['kip_whatsapp'] = $validated['kip_whatsapp'];
        } else {
            // Add regular scholarship data
            $applicationData['motivation_letter'] = $validated['motivation_letter'];
            $applicationData['gpa'] = $validated['gpa'];
            $applicationData['family_income'] = $validated['family_income'];
        }

        $application = ScholarshipApplication::create($applicationData);

        // Update user registration path to scholarship
        auth()->user()->update(['registration_path' => 'scholarship']);

        // If this is KIP scholarship, redirect with instructions to print the letter
        if ($scholarship->is_kip) {
            return redirect()->route('scholarships.my-applications')
                ->with('success', 'Aplikasi beasiswa KIP berhasil dikirim! Silakan klik tombol "Lihat Surat" untuk mencetak surat pernyataan Anda.');
        }

        return redirect()->route('scholarships.show', $scholarship)
            ->with('success', 'Aplikasi beasiswa berhasil dikirim! Kami akan meninjau aplikasi Anda dalam 1-2 minggu.');
    }

    public function myApplications()
    {
        $applications = ScholarshipApplication::with(['scholarship', 'reviewer'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->through(function ($application) {
                // Ensure scholarship relationship is loaded
                if (!$application->scholarship) {
                    $application->load('scholarship');
                }
                return $application;
            });

        return Inertia::render('Scholarships/MyApplications', [
            'applications' => $applications
        ]);
    }

    public function viewKipLetter(ScholarshipApplication $application)
    {
        // Check if user owns this application
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if this is KIP scholarship
        if (!$application->scholarship->is_kip) {
            abort(404, 'This is not a KIP scholarship application');
        }

        // Check if KIP data is complete
        if (!$application->kip_nama || !$application->kip_jenjang || !$application->kip_prodi || 
            !$application->kip_whatsapp || !$application->kip_registration_number) {
            abort(403, 'Data KIP belum lengkap');
        }

        return Inertia::render('Scholarships/KipLetter', [
            'application' => $application,
            'tanggal' => now()->locale('id')->isoFormat('D MMMM YYYY'),
            'academic_year' => \App\Models\WebSettings::first()?->academic_year ?? '2025/2026',
            'letter_content' => \App\Models\WebSettings::first()?->kip_letter_content,
            'manager_name' => \App\Models\WebSettings::first()?->kip_letter_manager_name ?? 'Ahmad Syarif Mutsanna, S.E., M.B.A',
            'manager_nuptk' => \App\Models\WebSettings::first()?->kip_letter_manager_nuptk ?? 'NUPTK. 3749765666130342',
            'city' => \App\Models\WebSettings::first()?->kip_letter_city ?? 'Purworejo',
        ]);
    }

    public function downloadKipWord(ScholarshipApplication $application)
    {
        // Check if user owns this application
        if ($application->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Check if this is KIP scholarship
        if (!$application->scholarship->is_kip) {
            abort(404, 'This is not a KIP scholarship application');
        }

        // Check if KIP data is complete
        if (!$application->kip_nama || !$application->kip_jenjang || !$application->kip_prodi || 
            !$application->kip_whatsapp || !$application->kip_registration_number) {
            abort(403, 'Data KIP belum lengkap');
        }

        return $this->generateKipLetter($application);
    }

    private function generateKipLetter(ScholarshipApplication $application)
    {
        try {
            $webSettings = \App\Models\WebSettings::first();
            $academicYear = $webSettings?->academic_year ?? '2025/2026';
            $managerName = $webSettings?->kip_letter_manager_name ?? 'Ahmad Syarif Mutsanna, S.E., M.B.A';
            $managerNuptk = $webSettings?->kip_letter_manager_nuptk ?? 'NUPTK. 3749765666130342';
            $city = $webSettings?->kip_letter_city ?? 'Purworejo';
            $letterContent = $webSettings?->kip_letter_content;
            
            // Create new PhpWord document instead of using template
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            
            // Set document properties
            $phpWord->getSettings()->setThemeFontLang(new \PhpOffice\PhpWord\Style\Language('id-ID'));
            
            // Create section
            $section = $phpWord->addSection([
                'marginTop' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(2),
                'marginBottom' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(2),
                'marginLeft' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(2),
                'marginRight' => \PhpOffice\PhpWord\Shared\Converter::cmToTwip(2),
            ]);
            
            // Define styles
            $phpWord->addFontStyle('headerStyle', [
                'name' => 'Times New Roman',
                'size' => 14,
                'bold' => true
            ]);
            
            $phpWord->addFontStyle('bodyStyle', [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            
            $phpWord->addParagraphStyle('centerAlign', [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
                'spaceAfter' => 200
            ]);
            
            $phpWord->addParagraphStyle('justifyAlign', [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH,
                'spaceAfter' => 120,
                'lineHeight' => 1.5
            ]);
            
            // Header
            $section->addText('SURAT PERNYATAAN', 'headerStyle', 'centerAlign');
            $section->addText('MAHASISWA BARU PENERIMA PIP PERGURUAN TINGGI', 'headerStyle', 'centerAlign');
            $section->addText('POLITEKNIK SAWUNGGALIH AJI TAHUN AKADEMIK', 'headerStyle', 'centerAlign');
            $section->addText($academicYear, 'headerStyle', 'centerAlign');
            
            $section->addTextBreak(1);
            
            // Identity section
            $section->addText('Yang bertanda tangan di bawah ini saya:', 'bodyStyle', 'justifyAlign');
            
            $identityTable = $section->addTable();
            $identityTable->addRow();
            $identityTable->addCell(3000)->addText('Nama', 'bodyStyle');
            $identityTable->addCell(500)->addText(':', 'bodyStyle');
            $identityTable->addCell(6000)->addText($application->kip_nama, 'bodyStyle');
            
            $identityTable->addRow();
            $identityTable->addCell(3000)->addText('Jenjang', 'bodyStyle');
            $identityTable->addCell(500)->addText(':', 'bodyStyle');
            $identityTable->addCell(6000)->addText($application->kip_jenjang, 'bodyStyle');
            
            $identityTable->addRow();
            $identityTable->addCell(3000)->addText('Prodi', 'bodyStyle');
            $identityTable->addCell(500)->addText(':', 'bodyStyle');
            $identityTable->addCell(6000)->addText($application->kip_prodi, 'bodyStyle');
            
            $identityTable->addRow();
            $identityTable->addCell(3000)->addText('No. WA Aktif', 'bodyStyle');
            $identityTable->addCell(500)->addText(':', 'bodyStyle');
            $identityTable->addCell(6000)->addText($application->kip_whatsapp, 'bodyStyle');
            
            $section->addTextBreak(1);
            
            // Statement Content
            if (!empty($letterContent)) {
                $paragraphs = explode("\n---\n", $letterContent);
                foreach ($paragraphs as $para) {
                    $para = str_replace(
                        ['{academic_year}', '{nama}'],
                        [$academicYear, $application->kip_nama],
                        $para
                    );
                    $html = '<div style="font-family: \'Times New Roman\'; font-size: 12pt; line-height: 1.5; text-align: justify;">' . $para . '</div>';
                    \PhpOffice\PhpWord\Shared\Html::addHtml($section, $html, false, false);
                }
            } else {
                // Statement introduction fallback
                $section->addText('Sehubungan dengan diterimanya Saya menjadi mahasiswa Politeknik Sawunggalih Aji tahun akademik ' . $academicYear . ' sebagai Penerima Bantuan KIP KULIAH Kemendiktisaintek, maka dengan ini Saya menyatakan :', 'bodyStyle', 'justifyAlign');
                
                // Numbered statements fallback
                $statements = [
                    '1. Menjunjung tinggi negara kesatuan Republik Indonesia yang berdasarkan Pancasila dan UUD 1945.',
                    '2. Berperan aktif dan berkontribusi dalam pelaksanaan tri darma pada Perguruan Tinggi.',
                    '3. Meningkatkan serta melaporkan prestasi akademik per semester kepada pengelola PIP Perguruan Tinggi.',
                    '4. Bersedia diberhentikan sebagai Penerima Bantuan KIP-KULIAH, apabila Saya terbukti memberikan keterangan data diri yang tidak benar/memalsukan data yang tidak sesuai dengan fakta sebagai kelengkapan persyaratan yang diperlukan pada proses verifikasi calon penerimaan Bantuan KIP KULIAH Politeknik Sawunggalih Aji',
                    '5. Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya mengambil Cuti Akademik, Drop Out, Non Aktif atau tidak mengikuti perkuliahan/KRS pada semester berjalan selama Satu Semester berdasarkan data kehadiran (presensi). Dan bersedia mengembalikan dana biaya hidup yang sudah diterima jika melanggar ketentuan tersebut diatas.',
                    '6. Bersedia diberhentikan sebagai Penerima Bantuan KIP KULIAH, apabila saya pindah prodi atau pindah ke Perguruan Tinggi lain.',
                    '7. Sanggup dan bersedia membayar biaya pendidikan selanjutnya, apabila saya menempuh studi melebihi dari jangka waktu yang ditetapkan sesuai ketentuan sebagaimana dimaksud pada Pedoman Penyelenggaraan Bantuan KIP KULIAH 2025 untuk mahasiswa Program Sarjana Terapan/Diploma IV selama 8 (delapan) semester dan Program Diploma III selama 6 (enam) semester.'
                ];
                
                foreach ($statements as $statement) {
                    $section->addText($statement, 'bodyStyle', 'justifyAlign');
                }
                
                $section->addTextBreak(1);
                
                // Closing statement fallback
                $section->addText('Demikian pernyataan ini Saya buat dan ditandatangani dengan sebenar-benarnya tanpa paksaan dari pihak manapun dan Saya sanggup menerima sanksi sesuai butir 1-7 dari surat pernyataan yang saya buat ini.', 'bodyStyle', 'justifyAlign');
            }
            
            $section->addTextBreak(2);
            
            // Signature section
            $signatureTable = $section->addTable();
            
            // Row 1: City & Date
            $signatureTable->addRow();
            $signatureTable->addCell(4500); // Empty left cell
            $rightCellDate = $signatureTable->addCell(4500);
            $rightCellDate->addText($city . ', ' . now()->locale('id')->isoFormat('D MMMM YYYY'), 'bodyStyle', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
            
            // Row 2: Titles (Pengelola KIP & Yang Menyatakan)
            $signatureTable->addRow();
            $leftCellTitle = $signatureTable->addCell(4500);
            $leftCellTitle->addText('Pengelola KIP Politeknik Sawunggalih Aji', 'bodyStyle');
            
            $rightCellTitle = $signatureTable->addCell(4500);
            $rightCellTitle->addText('Yang Menyatakan,', 'bodyStyle', ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
            $rightCellTitle->addText('Materai Rp.10.000,-', ['name' => 'Times New Roman', 'size' => 10, 'color' => 'red', 'underline' => 'single'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
            
            // Row 2: Spacing
            $signatureTable->addRow();
            $signatureTable->addCell(4500)->addTextBreak(3);
            $signatureTable->addCell(4500)->addTextBreak(3);
            
            // Row 3: Names
            $signatureTable->addRow();
            $leftCellName = $signatureTable->addCell(4500);
            $leftCellName->addText($managerName, ['name' => 'Times New Roman', 'size' => 12, 'underline' => 'single']);
            $leftCellName->addText($managerNuptk, ['name' => 'Times New Roman', 'size' => 11]);
            
            $rightCellName = $signatureTable->addCell(4500);
            $rightCellName->addText($application->kip_nama, ['name' => 'Times New Roman', 'size' => 12, 'underline' => 'single'], ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
            
            // Generate filename
            $fileName = 'Surat_Pernyataan_KIP_' . str_replace(' ', '_', $application->kip_nama) . '.docx';
            $tempFile = storage_path('app/temp/' . $fileName);
            
            // Create temp directory if not exists
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }
            
            // Save document
            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($tempFile);
            
            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal generate surat: ' . $e->getMessage()], 500);
        }
    }
}