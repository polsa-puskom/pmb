<?php

use Inertia\Inertia;
use App\Models\WebSettings;
use Illuminate\Http\Request;
use App\Exports\PesertaExport;
use App\Mail\SendEmailNotifikation;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Admin\Media;
use Illuminate\Support\Facades\Route;
use App\Jobs\SendEmailNotificationsJob;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentsController;
use App\Http\Controllers\Admin\WaveController;
use App\Http\Controllers\Admin\ExamsController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\InformasiProdiController;
use App\Http\Controllers\Admin\JalurPendaftaranController;
use App\Http\Controllers\InformasiProdiPublicController;
use App\Http\Controllers\Exams\HealthController;

use App\Http\Controllers\Admin\AdminEndValidation;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Exams\InterviewController;
use App\Http\Controllers\Exams\KnowledgeController;
use App\Http\Controllers\Admin\WebSettingController;
use App\Http\Controllers\Admin\LetterSettingController;
use App\Http\Controllers\Admin\ExamQuesionController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\DaftarPesertaContoller;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\AdminInterviewController;
use App\Http\Controllers\Admin\HealthVerificationController;
use App\Jobs\SendEmailJob;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Route::get('/send-email', function () {
//     $data = [
//         'email' => 'pmb@polsa.ac.id',
//         'name' => 'Syahrizal As',
//         'body' => 'Testing Kirim Email di Santri Koding'
//     ];

//     // dd($data);

//     // Mail::to('emailtujuan@gmail.com')->send(new SendEmailNotifikation($data));

//     // Mail::to($data['email'])->send(new SendEmailNotifikation($data));

//     dispatch(new SendEmailJob($data));

//     // dispatch(new SendEmailNotificationsJob($data, 'bayu23404@gmail.com'));



//     dd("Email Berhasil dikirim.");
// });

Route::get('/', function () {
    $webSettings = WebSettings::first();
    $partnerships = \App\Models\Partnership::active()->ordered()->get()->map(function ($partnership) {
        return [
            'id' => $partnership->id,
            'name' => $partnership->name,
            'logo_url' => $partnership->getFirstMediaUrl('logo'),
        ];
    });

    $informasiProdi = \App\Models\InformasiProdi::where('is_active', true)->latest()->get()->map(function ($item) {
        $item->foto_url = $item->getFirstMediaUrl('foto');
        return $item;
    });

    $alumni = \App\Models\Alumni::where('is_active', true)->latest()->get()->map(function ($item) {
        $item->foto_url = $item->getFirstMediaUrl('foto');
        return $item;
    });

    $jalurPendaftaran = \App\Models\JalurPendaftaran::active()->get();
    
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'brosur' => $webSettings ? $webSettings->getFirstMediaUrl('brosur') : null,
        'rincian_biaya' => $webSettings ? $webSettings->getFirstMediaUrl('rincian_biaya') : null,
        'partnerships' => $partnerships,
        'study_programs' => $webSettings ? ($webSettings->study_programs ?? []) : [],
        'informasiProdi' => $informasiProdi,
        'alumni' => $alumni,
        'jalurPendaftaran' => $jalurPendaftaran,
    ]);
})->name('welcome');

// Public informasi prodi
Route::get('/informasi-prodi', [InformasiProdiPublicController::class, 'index'])->name('informasi-prodi.public.index');
Route::get('/informasi-prodi/{id}', [InformasiProdiPublicController::class, 'show'])->name('informasi-prodi.public.show');

// Pilih jalur pendaftaran (publik & untuk user yang sudah login tapi belum pilih jalur)
Route::get('/pilih-jalur', function () {
    $jalurPendaftaran = \App\Models\JalurPendaftaran::active()->get();
    return \Inertia\Inertia::render('Auth/ChooseRegistrationPath', [
        'jalurPendaftaran' => $jalurPendaftaran,
    ]);
})->name('register.choose-path');

// Simpan pilihan jalur (untuk user yang sudah login via Google)
Route::post('/pilih-jalur', function (\Illuminate\Http\Request $request) {
    $request->validate(['slug' => 'required|string|in:regular,prestasi,scholarship,karyawan']);
    $user = auth()->user();
    if ($user) {
        $user->update([
            'registration_path' => $request->slug,
            'has_chosen_path' => true,
        ]);
    }
    return redirect()->route('dashboard');
})->middleware(['auth'])->name('register.save-path');

// Public download routes
Route::get('/download/brosur', function () {
    $webSettings = WebSettings::first();
    if (!$webSettings) {
        abort(404, 'File tidak ditemukan');
    }

    $media = $webSettings->getFirstMedia('brosur');
    if (!$media) {
        abort(404, 'Brosur tidak ditemukan');
    }

    // Get file extension from media
    $extension = $media->extension;
    $fileName = 'Brosur_POLSA.' . $extension;

    return response()->download($media->getPath(), $fileName, [
        'Content-Type' => $media->mime_type,
        'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
    ]);
})->name('download.brosur');

Route::get('/download/rincian-biaya', function () {
    $webSettings = WebSettings::first();
    if (!$webSettings) {
        abort(404, 'File tidak ditemukan');
    }

    $media = $webSettings->getFirstMedia('rincian_biaya');
    if (!$media) {
        abort(404, 'Rincian biaya tidak ditemukan');
    }

    // Get file extension from media
    $extension = $media->extension;
    $fileName = 'Rincian_Biaya_POLSA.' . $extension;

    return response()->download($media->getPath(), $fileName, [
        'Content-Type' => $media->mime_type,
        'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
    ]);
})->name('download.rincian-biaya');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->hasAnyRole(['admin', 'panitia', 'keuangan'])) {
            return Inertia::render('Admin/Dashboard');
        }
        
        // Check user registration path to determine dashboard type
        $user = $request->user();
        if ($user->registration_path === 'scholarship') {
            // Show scholarship dashboard
            $applications = \App\Models\ScholarshipApplication::with(['scholarship', 'reviewer'])
                ->where('user_id', $user->id)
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
        
        // Default PMB reguler dashboard
        $userProgress = [
            'currentStep' => 1, // Start at step 1
            'userType' => 'regular',
            'paymentStatus' => 'pending',
            'examStatus' => 'not_started',
            'admissionStatus' => 'pending',
            'registrationStatus' => 'not_started'
        ];


        
        // Determine progress based on user data with safe checks
        try {
            $form = $user->getForm ?? null;
            
            if ($form) {
                // Step 1: Form created (always completed if form exists)
                $userProgress['currentStep'] = 2; // Can fill personal data
                
                // Get accurate progress using existing method
                $progress = $user->getProgress();
                
                if ($progress) {
                    // Calculate overall completion
                    $totalProgress = 0;
                    $essentialFields = ['personal', 'address', 'education', 'parent'];
                    
                    foreach ($essentialFields as $field) {
                        if (isset($progress[$field])) {
                            $totalProgress += $progress[$field];
                        }
                    }
                    
                    $averageProgress = $totalProgress / count($essentialFields);
                    
                    // Step 2: Filling data (0-60%)
                    if ($averageProgress >= 60) {
                        $userProgress['currentStep'] = 3; // Ready for submission/payment
                    }
                    
                    // Step 3: Form submitted or payment
                    if (in_array($form->status, ['submitted', 'approved', 'pending', 'lulus', 'tidak lulus'])) {
                        $payment = $user->payments()->where('status', 'approved')->first();
                        if ($payment) {
                            $userProgress['paymentStatus'] = 'paid';
                        }
                        $userProgress['currentStep'] = $userProgress['paymentStatus'] === 'paid' ? 4 : 3;
                    }

                    // Step 4: Exam phase — cek apakah prodi butuh tes
                    $prodi = $form->prodi;
                    $needsExam = $prodi && (
                        $prodi->tes_ujian || $prodi->tes_kesehatan || $prodi->tes_wawancara
                    );

                    if ($userProgress['paymentStatus'] === 'paid') {
                        if (!$needsExam) {
                            // Tidak perlu tes, langsung skip ke step 5
                            $userProgress['examStatus'] = 'completed';
                            $userProgress['currentStep'] = 5;
                        } else {
                            $examHistory = $user->historyExam()->first();
                            if ($examHistory) {
                                $userProgress['examStatus'] = 'completed';
                                $userProgress['currentStep'] = 5;
                            } else {
                                $userProgress['currentStep'] = 4;
                            }
                        }
                    }

                    // Step 5: Results — gunakan end_status (sistem baru) atau status lama
                    if ($form->end_status === 'approved') {
                        $userProgress['admissionStatus'] = 'accepted';
                        $userProgress['examStatus'] = 'completed';
                        $userProgress['currentStep'] = 6;
                    } elseif ($form->end_status === 'rejected') {
                        $userProgress['admissionStatus'] = 'rejected';
                        $userProgress['currentStep'] = 5;
                    } elseif ($form->status === 'lulus') {
                        $userProgress['admissionStatus'] = 'accepted';
                        $userProgress['examStatus'] = 'completed';
                        $userProgress['currentStep'] = 6;
                    } elseif ($form->status === 'tidak lulus') {
                        $userProgress['admissionStatus'] = 'rejected';
                        $userProgress['currentStep'] = 5;
                    }
                }
            }
            // Sync with new registration payment + NIM status
            try {
                $regPayment = $user->registrationPayment;
                if ($regPayment) {
                    if (($regPayment->status === 'completed') || ($regPayment->remaining_amount !== null && $regPayment->remaining_amount <= 0)) {
                        $userProgress['paymentStatus'] = 'paid';
                    }
                    if ($regPayment->nim_issued) {
                        $userProgress['registrationStatus'] = 'completed';
                        $userProgress['currentStep'] = max($userProgress['currentStep'], 6);
                    }
                }
            } catch (\Throwable $t) {
                \Log::warning('Sync registration payment failed: ' . $t->getMessage());
            }
        } catch (\Exception $e) {
            // If there's any error, use default progress
            \Log::error('Dashboard progress calculation error: ' . $e->getMessage());
        }
        
        return Inertia::render('Dashboard', [
            'userProgress' => $userProgress
        ]);
    })->name('dashboard');

    Route::patch('/notification/{id}', function ($id) {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return;
    })->name('notifications.read');

    Route::delete('/notification/{id}', function ($id) {
        auth()->user()->notifications()->where('id', $id)->delete();
        return;
    })->name('notifications.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/submission', [FormController::class, 'submission'])->name('form.submission');
    Route::post('/submission', [FormController::class, 'submissionStore'])->name('form.submission.store');
    Route::post('/submission-final', [FormController::class, 'submitFinalValidation'])->name('form.submission.final');

    Route::get('/payment', [PaymentController::class, 'index'])->name('form.payment');
    Route::post('/payment', [PaymentController::class, 'store'])->name('form.payment.store');
    Route::delete('/payment/{id}', [PaymentController::class, 'userDestroy'])->name('form.payment.destroy');

    Route::middleware(['payform'])->prefix('/form')->name('form.')->group(function () {
        Route::get('/print', [FormController::class, 'pdf'])->name('pdf-print');
        Route::get('/{id}', [FormController::class, 'edit'])->name('edit');
        Route::patch('/', [FormController::class, 'update'])->name('update');
        Route::post('/validation', [FormController::class, 'validation'])->name('validation');
    });

    Route::middleware(['payform'])->prefix('/documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentsController::class, 'index'])->name('index');
        Route::post('/', [DocumentsController::class, 'update'])->name('update');
    });

    // Student Payment Status Route (Main Menu)
    Route::get('/payment-status', [\App\Http\Controllers\Student\PaymentStatusController::class, 'index'])->name('student.payment-status');

    // Student Acceptance Letter
    Route::get('/acceptance-letter', [\App\Http\Controllers\Student\AcceptanceLetterController::class, 'show'])->name('student.acceptance-letter');

    // Student Registration Payment Routes
    Route::middleware(['payform'])->prefix('/registration-payment')->name('student.registration-payment.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Student\RegistrationPaymentController::class, 'index'])->name('index');
        Route::post('/full', [\App\Http\Controllers\Student\RegistrationPaymentController::class, 'chooseFullPayment'])->name('full');
        Route::post('/installment', [\App\Http\Controllers\Student\RegistrationPaymentController::class, 'chooseInstallmentPayment'])->name('installment');
        Route::get('/status', [\App\Http\Controllers\Student\RegistrationPaymentController::class, 'status'])->name('status');
    });

    // Student Installments Routes
    Route::middleware(['payform'])->prefix('/installments')->name('student.installments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StudentInstallmentController::class, 'index'])->name('index');
        Route::post('/{installment}/upload-proof', [\App\Http\Controllers\StudentInstallmentController::class, 'uploadPaymentProof'])->name('upload-proof');
        Route::get('/{installment}', [\App\Http\Controllers\StudentInstallmentController::class, 'show'])->name('show');
    });

    Route::middleware(['formapproved'])->prefix('/exams')->name('exams.')->group(function () {
        Route::middleware(['examaccess:tes_kesehatan'])->group(function () {
            Route::get('/health', [HealthController::class, 'index'])->name('health');
            Route::post('/health', [HealthController::class, 'update'])->name('health.update');
        });

        Route::middleware(['examaccess:tes_ujian'])->group(function () {
            Route::get('/knowledge', [KnowledgeController::class, 'index'])->name('knowledge');
            Route::get('/knowledge/{id}', [KnowledgeController::class, 'exams'])->name('knowledge.exams');
            Route::post('/knowledge/{id}', [KnowledgeController::class, 'start'])->name('knowledge.start');
            Route::patch('/knowledge/{id}', [KnowledgeController::class, 'store'])->name('knowledge.store');
        });

        Route::middleware(['examaccess:tes_wawancara'])->group(function () {
            Route::get('/interview', [InterviewController::class, 'index'])->name('interview');
        });
    });
});

// Public Scholarship Routes (for students)
Route::get('/scholarships', [\App\Http\Controllers\ScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [\App\Http\Controllers\ScholarshipController::class, 'show'])->name('scholarships.show');

// Authenticated Scholarship Routes (for students)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/scholarships/{scholarship}/apply', [\App\Http\Controllers\ScholarshipController::class, 'apply'])->name('scholarships.apply');
    Route::post('/scholarships/apply', [\App\Http\Controllers\ScholarshipController::class, 'storeApplication'])->name('scholarships.store-application');
    Route::get('/my-scholarship-applications', [\App\Http\Controllers\ScholarshipController::class, 'myApplications'])->name('scholarships.my-applications');
    Route::get('/scholarship-applications/{application}/kip-letter', [\App\Http\Controllers\ScholarshipController::class, 'viewKipLetter'])->name('scholarships.view-kip-letter');
    Route::get('/scholarship-applications/{application}/kip-word', [\App\Http\Controllers\ScholarshipController::class, 'downloadKipWord'])->name('scholarships.download-kip-word');
});

// Admin routes for downloading and previewing documents
Route::middleware(['auth', 'verified', "role:admin,panitia"])->group(function () {
    Route::get('/admin/scholarship-documents/{application}/{document}', [\App\Http\Controllers\Admin\ScholarshipController::class, 'downloadDocument'])->name('admin.scholarship-documents.download');
    Route::get('/admin/scholarship-documents/{application}/{document}/preview', [\App\Http\Controllers\Admin\ScholarshipController::class, 'previewDocument'])->name('admin.scholarship-documents.preview');
});

Route::middleware(['auth', 'verified', "role:admin,panitia,keuangan"])->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
    Route::get('/dashboard-chart', [DashboardController::class, 'index'])->name('dashboard.chart');

    Route::middleware(['role:admin,panitia'])->group(function () {

        Route::get('/daftar-peserta', [DaftarPesertaContoller::class, 'index'])->name('daftar_peserta');
        Route::get('/daftar-peserta/{peserta}', [DaftarPesertaContoller::class, 'show'])->name('daftar_peserta.show');
        Route::delete('/daftar-peserta/{peserta}', [DaftarPesertaContoller::class, 'destroy'])->name('daftar_peserta.destroy');
        Route::get('/data-mahasiswa', [DaftarPesertaContoller::class, 'laporanAll'])->name('data_mahasiswa');
        // Route::get('/export-data', [DaftarPesertaContoller::class, 'export'])->name('daftar_peserta.export');

        Route::post('/export-peserta', function (Request $request) {
            try {
                $filteredData = $request->input('filteredData', []);
                
                if (empty($filteredData)) {
                    return response()->json(['error' => 'Tidak ada data untuk diexport'], 400);
                }
                
                $timestamp = now()->format('d_m_Y_H_i_s');
                $filename = "DATA_MAHASISWA_{$timestamp}.xlsx";
                
                return Excel::download(new PesertaExport($filteredData), $filename);
                
            } catch (\Exception $e) {
                Log::error('Export Excel error:', ['message' => $e->getMessage()]);
                return response()->json(['error' => 'Terjadi kesalahan saat export: ' . $e->getMessage()], 500);
            }
        })->name('export-peserta');

        Route::post('/export-peserta-pdf', function (Request $request) {
            try {
                $filteredData = $request->input('filteredData', []);
                $prodiName = $request->input('prodiName', 'Semua Program Studi');
                
                Log::info('PDF Export request received', [
                    'data_count' => count($filteredData),
                    'prodi_name' => $prodiName
                ]);
                
                if (empty($filteredData)) {
                    Log::warning('PDF Export: No data provided');
                    return response()->json(['error' => 'Tidak ada data untuk diexport'], 400);
                }
                
                // Validate data structure
                $validData = [];
                foreach ($filteredData as $index => $item) {
                    if (is_array($item) && isset($item['name'])) {
                        $validData[] = $item;
                    } else {
                        Log::warning('Invalid data item at index: ' . $index);
                    }
                }
                
                if (empty($validData)) {
                    Log::warning('PDF Export: No valid data after validation');
                    return response()->json(['error' => 'Data tidak valid untuk diexport'], 400);
                }
                
                $pdfExport = new \App\Exports\PesertaPdfExport($validData, $prodiName);
                $result = $pdfExport->generate();
                
                $timestamp = now()->format('d_m_Y_H_i_s');
                $prodiFormatted = preg_replace('/[^A-Za-z0-9_]/', '_', $prodiName);
                $filename = "LAPORAN_{$prodiFormatted}_{$timestamp}.pdf";
                
                Log::info('PDF Export successful', ['filename' => $filename]);
                
                // Check if result is PDF or HTML fallback
                if ($result instanceof \Illuminate\Http\Response) {
                    return $result; // HTML fallback
                } elseif ($result instanceof \App\Helper\MyPdf) {
                    // MyPdf instance - output as PDF
                    return response($result->Output('S'), 200, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => 'attachment; filename="' . $filename . '"'
                    ]);
                } else {
                    return $result->download($filename); // DomPDF download
                }
                
            } catch (\Exception $e) {
                Log::error('Export PDF error:', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]);
                return response()->json([
                    'error' => 'Terjadi kesalahan saat export PDF: ' . $e->getMessage()
                ], 500);
            }
        })->name('export-peserta-pdf');

        Route::get('/media', [MediaController::class, 'index'])->name('media');
        Route::post('/media', [MediaController::class, 'update'])->name('media.update');

        
        // User Management Routes
        Route::get('/user-management', [UserManagementController::class, 'index'])->name('user-management.index');
        Route::post('/user-management/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('user-management.reset-password');
        Route::patch('/user-management/{id}/update-path', function (\Illuminate\Http\Request $request, $id) {
            $request->validate(['registration_path' => 'required|in:regular,prestasi,scholarship,karyawan']);
            \App\Models\User::findOrFail($id)->update([
                'registration_path' => $request->registration_path,
                'has_chosen_path' => true,
            ]);
            return redirect()->back()->with('success', 'Jalur pendaftaran berhasil diubah');
        })->name('user-management.update-path');
        Route::delete('/user-management/{id}', [UserManagementController::class, 'destroy'])->name('user-management.destroy');

        // Informasi Prodi
        Route::get('/informasi-prodi', [InformasiProdiController::class, 'index'])->name('informasi-prodi.index');
        Route::post('/informasi-prodi', [InformasiProdiController::class, 'store'])->name('informasi-prodi.store');
        Route::post('/informasi-prodi/{id}', [InformasiProdiController::class, 'update'])->name('informasi-prodi.update');
        Route::delete('/informasi-prodi/{id}', [InformasiProdiController::class, 'destroy'])->name('informasi-prodi.destroy');

        // Alumni
        Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
        Route::post('/alumni', [AlumniController::class, 'store'])->name('alumni.store');
        Route::post('/alumni/{id}', [AlumniController::class, 'update'])->name('alumni.update');
        Route::delete('/alumni/{id}', [AlumniController::class, 'destroy'])->name('alumni.destroy');

        // Jalur Pendaftaran
        Route::get('/jalur-pendaftaran', [JalurPendaftaranController::class, 'index'])->name('jalur-pendaftaran.index');
        Route::post('/jalur-pendaftaran', [JalurPendaftaranController::class, 'store'])->name('jalur-pendaftaran.store');
        Route::patch('/jalur-pendaftaran/{id}', [JalurPendaftaranController::class, 'update'])->name('jalur-pendaftaran.update');
        Route::delete('/jalur-pendaftaran/{id}', [JalurPendaftaranController::class, 'destroy'])->name('jalur-pendaftaran.destroy');

        Route::get('/program-studi', [ProdiController::class, 'index'])->name('prodi');
        Route::post('/program-studi', [ProdiController::class, 'store'])->name('prodi.store');
        Route::patch('/program-studi/{id}', [ProdiController::class, 'update'])->name('prodi.update');
        Route::delete('/program-studi/{id}', [ProdiController::class, 'destroy'])->name('prodi.destroy');

        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::patch('/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

        Route::get('/wave', [WaveController::class, 'index'])->name('wave');
        Route::post('/wave', [WaveController::class, 'store'])->name('wave.store');
        Route::patch('/wave/{id}', [WaveController::class, 'update'])->name('wave.update');
        Route::delete('/wave/{id}', [WaveController::class, 'destroy'])->name('wave.destroy');

        Route::get('/exams', [ExamsController::class, 'index'])->name('exams');
        Route::post('/exams', [ExamsController::class, 'store'])->name('exams.store');
        Route::patch('/exams/{id}', [ExamsController::class, 'update'])->name('exams.update');
        Route::delete('/exams/{id}', [ExamsController::class, 'destroy'])->name('exams.destroy');

        Route::get('/exams/{exam_id}', [ExamQuesionController::class, 'index'])->name('exams.questions');
        Route::post('/exams/{exam_id}/questions', [ExamQuesionController::class, 'store'])->name('exams.questions.store');
        Route::patch('/exams/{exam_id}/questions/{question_id}', [ExamQuesionController::class, 'update'])->name('exams.questions.update');
        Route::delete('/exams/{exam_id}/questions/{question_id}', [ExamQuesionController::class, 'destroy'])->name('exams.questions.destroy');


        Route::get('/verification', [VerificationController::class, 'view'])->name('verification');
        Route::get('/verification/{id}', [VerificationController::class, 'index'])->name('verification.user');
        Route::patch('/verification/{id}', [VerificationController::class, 'update'])->name('verification.user.update');

        Route::get('/health-verification', [HealthVerificationController::class, 'index'])->name('health-verification');
        Route::post('/health-verification/{id}', [HealthVerificationController::class, 'update'])->name('health-verification.update');

        Route::get('/interview', [AdminInterviewController::class, 'index'])->name('interview');
        Route::post('/interview/{id}', [AdminInterviewController::class, 'update'])->name('interview.update');
        Route::get('/interview/search/{search}', [AdminInterviewController::class, 'search'])->name('interview.search');

        Route::get('/end-validation', [AdminEndValidation::class, 'index'])->name('end-validation');
        Route::get('/end-validation/{id}', [AdminEndValidation::class, 'show'])->name('end-validation.show');
        Route::patch('/end-validation/{id}', [AdminEndValidation::class, 'update'])->name('end-validation.update');

        // Admin Acceptance Letter
        Route::get('/acceptance-letter/{user}', [\App\Http\Controllers\Student\AcceptanceLetterController::class, 'adminShow'])->name('admin.acceptance-letter');

        // Scholarship Routes
        Route::get('/scholarships', [\App\Http\Controllers\Admin\ScholarshipController::class, 'index'])->name('scholarships.index');
        Route::get('/scholarships/create', [\App\Http\Controllers\Admin\ScholarshipController::class, 'create'])->name('scholarships.create');
        Route::post('/scholarships', [\App\Http\Controllers\Admin\ScholarshipController::class, 'store'])->name('scholarships.store');
        Route::get('/scholarships/{scholarship}', [\App\Http\Controllers\Admin\ScholarshipController::class, 'show'])->name('scholarships.show');
        Route::get('/scholarships/{scholarship}/edit', [\App\Http\Controllers\Admin\ScholarshipController::class, 'edit'])->name('scholarships.edit');
        Route::patch('/scholarships/{scholarship}', [\App\Http\Controllers\Admin\ScholarshipController::class, 'update'])->name('scholarships.update');
        Route::delete('/scholarships/{scholarship}', [\App\Http\Controllers\Admin\ScholarshipController::class, 'destroy'])->name('scholarships.destroy');
        
        // Scholarship Requirements Routes
        Route::get('/scholarships/{scholarship}/requirements', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'index'])->name('scholarships.requirements.index');
        Route::get('/scholarships/{scholarship}/requirements/create', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'create'])->name('scholarships.requirements.create');
        Route::post('/scholarships/{scholarship}/requirements', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'store'])->name('scholarships.requirements.store');
        Route::get('/scholarships/{scholarship}/requirements/{requirement}/edit', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'edit'])->name('scholarships.requirements.edit');
        Route::patch('/scholarships/{scholarship}/requirements/{requirement}', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'update'])->name('scholarships.requirements.update');
        Route::delete('/scholarships/{scholarship}/requirements/{requirement}', [\App\Http\Controllers\Admin\ScholarshipRequirementController::class, 'destroy'])->name('scholarships.requirements.destroy');
        
        Route::get('/scholarship-applications', [\App\Http\Controllers\Admin\ScholarshipController::class, 'applications'])->name('scholarship-applications');
        
        // KIP Management Routes
        Route::get('/kip', [\App\Http\Controllers\Admin\KipController::class, 'index'])->name('kip.index');
        Route::get('/kip/{application}', [\App\Http\Controllers\Admin\KipController::class, 'show'])->name('kip.show');
        Route::post('/kip/{application}/assign-nim', [\App\Http\Controllers\Admin\KipController::class, 'assignNim'])->name('kip.assign-nim');
        Route::put('/kip/{application}/update-nim', [\App\Http\Controllers\Admin\KipController::class, 'updateNim'])->name('kip.update-nim');
        Route::delete('/kip/{application}/remove-nim', [\App\Http\Controllers\Admin\KipController::class, 'removeNim'])->name('kip.remove-nim');
        Route::patch('/scholarship-applications/{application}/status', [\App\Http\Controllers\Admin\ScholarshipController::class, 'updateApplicationStatus'])->name('scholarship-applications.update-status');
        Route::delete('/scholarship-applications/{application}', [\App\Http\Controllers\Admin\ScholarshipController::class, 'deleteApplication'])->name('scholarship-applications.delete');

        // Registration Fees Management Routes
        Route::resource('registration-fees', \App\Http\Controllers\Admin\RegistrationFeeController::class)->names([
            'index' => 'registration-fees.index',
            'create' => 'registration-fees.create',
            'store' => 'registration-fees.store',
            'show' => 'registration-fees.show',
            'edit' => 'registration-fees.edit',
            'update' => 'registration-fees.update',
            'destroy' => 'registration-fees.destroy',
        ]);
        Route::patch('/registration-fees/{registrationFee}/toggle-status', [\App\Http\Controllers\Admin\RegistrationFeeController::class, 'toggleStatus'])->name('registration-fees.toggle-status');
        
        // Student Installments Management Routes
        Route::get('/student-installments', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'index'])->name('student-installments.index');
        Route::get('/student-installments/{installment}', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'show'])->name('student-installments.show');
        Route::patch('/student-installments/{installment}/approve', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'approve'])->name('student-installments.approve');
        Route::patch('/student-installments/{installment}/reject', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'reject'])->name('student-installments.reject');
        Route::patch('/student-installments/{installment}/notes', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'updateNotes'])->name('student-installments.update-notes');
        Route::delete('/student-installments/{installment}', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'destroy'])->name('student-installments.destroy');
        Route::get('/nim-eligibility', [\App\Http\Controllers\Admin\StudentInstallmentController::class, 'nimEligibility'])->name('nim-eligibility');
        
        // File Manager Routes
        Route::get('/file-manager', [\App\Http\Controllers\Admin\FileManagerController::class, 'index'])->name('file-manager.index');
        Route::post('/file-manager/upload-brosur', [\App\Http\Controllers\Admin\FileManagerController::class, 'uploadBrosur'])->name('file-manager.upload-brosur');
        Route::post('/file-manager/upload-rincian-biaya', [\App\Http\Controllers\Admin\FileManagerController::class, 'uploadRincianBiaya'])->name('file-manager.upload-rincian-biaya');
        Route::delete('/file-manager/delete-file', [\App\Http\Controllers\Admin\FileManagerController::class, 'deleteFile'])->name('file-manager.delete-file');
        Route::get('/file-manager/download/{type}', [\App\Http\Controllers\Admin\FileManagerController::class, 'downloadFile'])->name('file-manager.download');

        // Partnership Routes
        Route::resource('partnerships', \App\Http\Controllers\Admin\PartnershipController::class)->names([
            'index' => 'partnerships.index',
            'create' => 'partnerships.create',
            'store' => 'partnerships.store',
            'show' => 'partnerships.show',
            'edit' => 'partnerships.edit',
            'update' => 'partnerships.update',
            'destroy' => 'partnerships.destroy',
        ]);
    });

    Route::middleware(['role:keuangan,admin'])->group(function () {
        Route::get('/payment', [AdminPaymentController::class, 'index'])->name('payment');
        Route::patch('/payment/{id}', [AdminPaymentController::class, 'update'])->name('payment.update');
        Route::delete('/payment/{id}', [AdminPaymentController::class, 'destroy'])->name('payment.destroy');

        // Student NIM Management Routes
        Route::prefix('/student-nim')->name('student-nim.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\StudentNimController::class, 'index'])->name('index');
            Route::get('/{user}', [\App\Http\Controllers\Admin\StudentNimController::class, 'show'])->name('show');
            Route::post('/{user}/issue-nim', [\App\Http\Controllers\Admin\StudentNimController::class, 'issueNim'])->name('issue');
            Route::delete('/{user}/revoke-nim', [\App\Http\Controllers\Admin\StudentNimController::class, 'revokeNim'])->name('revoke');
        });
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/user', [UsersController::class, 'view'])->name('user');
        Route::get('/user-data', [UsersController::class, 'index'])->name('user.index');
        Route::get('/user/search/{search}', [UsersController::class, 'search'])->name('user.search');
        Route::patch('/user/{id}', [UsersController::class, 'update'])->name('user.update');
        Route::delete('/user/{id}', [UsersController::class, 'destroy'])->name('user.destroy');

        Route::get('/web-setting', [WebSettingController::class, 'index'])->name('web-setting');
        Route::patch('/web-setting/backup', [WebSettingController::class, 'backup'])->name('web-setting.backup');
        Route::match(['post', 'patch'], '/web-setting', [WebSettingController::class, 'update'])->name('web-setting.update');
        Route::patch('/web-setting/study-programs', [WebSettingController::class, 'updateStudyPrograms'])->name('web-setting.study-programs');

        Route::get('/letter-setting', [LetterSettingController::class, 'index'])->name('letter-setting');
        Route::post('/letter-setting', [LetterSettingController::class, 'update'])->name('letter-setting.update');
    });
});


Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);


require __DIR__ . '/auth.php';
