<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRegistrationPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StudentNimController extends Controller
{
    public function index(Request $request)
    {
        // Query untuk mahasiswa reguler dengan pembayaran registrasi
        $regularStudentsQuery = StudentRegistrationPayment::with(['user.getForm.prodi', 'registrationFee']);
        
        // Query untuk mahasiswa beasiswa yang sudah diterima (KECUALI KIP)
        $scholarshipStudentsQuery = \App\Models\User::with(['getForm.prodi', 'scholarshipApplications.scholarship'])
            ->whereHas('scholarshipApplications', function ($q) {
                $q->where('status', 'approved')
                  ->whereHas('scholarship', function ($subQ) {
                      $subQ->where('is_kip', false); // Exclude KIP scholarships
                  });
            })
            // Mahasiswa beasiswa bisa langsung dapat NIM tanpa harus mengisi form dulu
            ->where('registration_path', 'scholarship');

        // Filter berdasarkan tipe mahasiswa
        $includeRegular = true;
        $includeScholarship = true;
        
        if ($request->filled('student_type')) {
            if ($request->student_type === 'regular') {
                $includeScholarship = false;
            } elseif ($request->student_type === 'scholarship') {
                $includeRegular = false;
            }
        }

        // Filter untuk mahasiswa reguler
        if ($request->filled('payment_status')) {
            if ($request->payment_status === 'completed') {
                $regularStudentsQuery->where('remaining_amount', '<=', 0);
            } elseif ($request->payment_status === 'pending') {
                $regularStudentsQuery->where('remaining_amount', '>', 0);
            }
        } else {
            // Default: hanya yang sudah lunas untuk mahasiswa reguler
            $regularStudentsQuery->where('remaining_amount', '<=', 0);
        }

        if ($request->filled('nim_status')) {
            if ($request->nim_status === 'issued') {
                $regularStudentsQuery->where('nim_issued', true);
                $scholarshipStudentsQuery->whereNotNull('nim');
            } elseif ($request->nim_status === 'not_issued') {
                $regularStudentsQuery->where('nim_issued', false);
                $scholarshipStudentsQuery->whereNull('nim');
            }
        }

        if ($request->filled('prodi_id')) {
            $regularStudentsQuery->whereHas('user.getForm', function ($q) use ($request) {
                $q->where('prodi_id', $request->prodi_id);
            });
            $scholarshipStudentsQuery->where(function ($q) use ($request) {
                $q->whereHas('getForm', function ($subQ) use ($request) {
                    $subQ->where('prodi_id', $request->prodi_id);
                })->orWhere('id', 0); // Tidak ada yang match jika belum pilih prodi
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $regularStudentsQuery->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
            $scholarshipStudentsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Ambil data mahasiswa reguler
        $regularStudents = collect();
        if ($includeRegular) {
            $regularStudents = $regularStudentsQuery->get()->map(function ($payment) {
            return [
                'id' => $payment->user->id,
                'type' => 'regular',
                'payment_id' => $payment->id,
                'payment_type' => $payment->payment_type,
                'total_amount' => $payment->total_amount,
                'paid_amount' => $payment->paid_amount,
                'remaining_amount' => $payment->remaining_amount,
                'status' => $payment->status,
                'nim_issued' => $payment->nim_issued,
                'nim' => $payment->nim ?? $payment->user->nim,
                'nim_issued_at' => $payment->nim_issued_at,
                'payment_progress' => $payment->payment_progress,
                'is_fully_paid' => $payment->is_fully_paid,
                'can_issue_nim' => $payment->can_issue_nim,
                'formatted_total_amount' => $payment->formatted_total_amount,
                'formatted_paid_amount' => $payment->formatted_paid_amount,
                'formatted_remaining_amount' => $payment->formatted_remaining_amount,
                'user' => [
                    'id' => $payment->user->id,
                    'name' => $payment->user->name,
                    'email' => $payment->user->email,
                    'nim' => $payment->user->nim,
                    'prodi' => $payment->user->getForm && $payment->user->getForm->prodi ? [
                        'id' => $payment->user->getForm->prodi->id,
                        'nama_prodi' => $payment->user->getForm->prodi->nama_prodi,
                        'jenjang' => $payment->user->getForm->prodi->jenjang,
                    ] : null,
                ],
                'registration_fee' => [
                    'program_name' => $payment->registrationFee->program_name,
                    'program_code' => $payment->registrationFee->program_code,
                ]
            ];
            });
        }

        // Ambil data mahasiswa beasiswa
        $scholarshipStudents = collect();
        if ($includeScholarship) {
            $scholarshipStudents = $scholarshipStudentsQuery->get()->map(function ($user) {
            $latestApplication = $user->scholarshipApplications
                ->where('status', 'approved')
                ->filter(function ($app) {
                    return !$app->scholarship->is_kip; // Exclude KIP scholarships
                })
                ->first();
            return [
                'id' => $user->id,
                'type' => 'scholarship',
                'payment_id' => null,
                'payment_type' => 'scholarship',
                'total_amount' => 0,
                'paid_amount' => 0,
                'remaining_amount' => 0,
                'status' => 'completed',
                'nim_issued' => $user->nim ? true : false,
                'nim' => $user->nim,
                'nim_issued_at' => null,
                'payment_progress' => 100,
                'is_fully_paid' => true,
                'can_issue_nim' => true,
                'formatted_total_amount' => 'Rp 0',
                'formatted_paid_amount' => 'Rp 0',
                'formatted_remaining_amount' => 'Rp 0',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nim' => $user->nim,
                    'prodi' => $user->getForm && $user->getForm->prodi ? [
                        'id' => $user->getForm->prodi->id,
                        'nama_prodi' => $user->getForm->prodi->nama_prodi,
                        'jenjang' => $user->getForm->prodi->jenjang,
                    ] : [
                        'id' => null,
                        'nama_prodi' => 'Belum Pilih Prodi',
                        'jenjang' => '-',
                    ],
                ],
                'registration_fee' => [
                    'program_name' => $latestApplication->scholarship->name ?? 'Beasiswa',
                    'program_code' => 'SCHOLARSHIP',
                ],
                'scholarship' => [
                    'name' => $latestApplication->scholarship->name ?? 'Beasiswa',
                    'type' => $latestApplication->scholarship->type ?? 'full',
                ]
            ];
            });
        }

        // Gabungkan dan paginate
        $allStudents = $regularStudents->concat($scholarshipStudents)
            ->sortByDesc('user.name')
            ->values();

        // Manual pagination
        $perPage = 15;
        $currentPage = $request->get('page', 1);
        $total = $allStudents->count();
        $offset = ($currentPage - 1) * $perPage;
        $items = $allStudents->slice($offset, $perPage)->values();

        $payments = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $prodis = \App\Models\Prodi::orderBy('nama_prodi')->get(['id', 'nama_prodi', 'jenjang']);

        return Inertia::render('Admin/StudentNim/Index', [
            'payments' => $payments,
            'prodis' => $prodis,
            'filters' => $request->only(['payment_status', 'nim_status', 'prodi_id', 'search', 'student_type'])
        ]);
    }

    public function issueNim(Request $request, $userId)
    {
        $user = \App\Models\User::findOrFail($userId);
        
        $request->validate([
            'nim' => 'required|string|max:20|unique:users,nim,' . $user->id,
        ]);

        if ($user->nim) {
            return back()->withErrors(['nim' => 'NIM sudah diberikan untuk mahasiswa ini']);
        }

        // Cek apakah mahasiswa layak mendapat NIM
        $isEligible = false;
        $payment = null;

        // Cek mahasiswa reguler (harus lunas pembayaran registrasi)
        $payment = StudentRegistrationPayment::where('user_id', $user->id)->first();
        if ($payment && $payment->is_fully_paid) {
            $isEligible = true;
        }

        // Cek mahasiswa beasiswa (sudah diterima beasiswa NON-KIP)
        if (!$isEligible && $user->hasScholarship()) {
            // Pastikan bukan beasiswa KIP
            $hasNonKipScholarship = $user->scholarshipApplications()
                ->where('status', 'approved')
                ->whereHas('scholarship', function ($q) {
                    $q->where('is_kip', false);
                })
                ->exists();
            
            if ($hasNonKipScholarship) {
                $isEligible = true;
            }
        }

        if (!$isEligible) {
            return back()->withErrors(['nim' => 'Mahasiswa belum memenuhi syarat untuk mendapat NIM']);
        }

        DB::beginTransaction();
        try {
            // Update payment record jika ada (mahasiswa reguler)
            if ($payment) {
                $payment->update([
                    'nim_issued' => true,
                    'nim' => $request->nim,
                    'nim_issued_at' => now(),
                    'nim_issued_by' => Auth::id(),
                    'status' => 'completed'
                ]);
            }

            // Update user dengan NIM
            $user->update([
                'nim' => $request->nim
            ]);

            // Update scholarship application jika mahasiswa beasiswa NON-KIP
            if ($user->hasScholarship()) {
                $user->scholarshipApplications()
                    ->where('status', 'approved')
                    ->whereHas('scholarship', function ($q) {
                        $q->where('is_kip', false);
                    })
                    ->update(['nim' => $request->nim]);
            }

            DB::commit();

            // Send notification to student
            try {
                $notifMsg = "Selamat! NIM Anda telah diterbitkan: {$request->nim}. Anda resmi terdaftar sebagai mahasiswa Politeknik Sawunggalih Aji.";
                $waMessage = "*NIM Diterbitkan!*\nSelamat {$user->name}, NIM Anda telah diterbitkan.\n\n*NIM:* {$request->nim}\n\n~PMB Politeknik Sawunggalih Aji";

                if ($user->phone) {
                    dispatch(new \App\Jobs\SendNotificationByWhatsApp($user->phone, $waMessage));
                }
                if ($user->email) {
                    dispatch(new \App\Jobs\SendEmailJob(['email' => $user->email, 'name' => $user->name, 'message' => $notifMsg]));
                }
                $user->notify(new \App\Notifications\Candidate('NIM Diterbitkan', $notifMsg));
            } catch (\Exception $e) {
                \Log::error('Failed to send NIM notification: ' . $e->getMessage());
            }

            return back()->with('success', 'NIM berhasil diberikan kepada ' . $user->name);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['nim' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function revokeNim($id)
    {
        // Try to find as payment first (regular student)
        $payment = StudentRegistrationPayment::find($id);
        $user = null;
        
        if ($payment) {
            // Regular student
            $user = $payment->user;
            if (!$payment->nim_issued) {
                return back()->withErrors(['error' => 'NIM belum diberikan untuk mahasiswa ini']);
            }
        } else {
            // Try to find as user (scholarship student)
            $user = \App\Models\User::find($id);
            if (!$user || !$user->nim) {
                return back()->withErrors(['error' => 'NIM belum diberikan untuk mahasiswa ini']);
            }
        }

        DB::beginTransaction();
        try {
            // Update payment record if exists (regular student)
            if ($payment) {
                $payment->update([
                    'nim_issued' => false,
                    'nim' => null,
                    'nim_issued_at' => null,
                    'nim_issued_by' => null,
                    'status' => $payment->is_fully_paid ? 'completed' : 'partial'
                ]);
            }

            // Update user
            $user->update([
                'nim' => null
            ]);

            // Update scholarship application if exists (NON-KIP only)
            if ($user->hasScholarship()) {
                $user->scholarshipApplications()
                    ->where('status', 'approved')
                    ->whereHas('scholarship', function ($q) {
                        $q->where('is_kip', false);
                    })
                    ->update(['nim' => null]);
            }

            DB::commit();

            return back()->with('success', 'NIM berhasil dicabut dari ' . $user->name);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show($id)
    {
        // Try to find as payment first (regular student)
        $payment = StudentRegistrationPayment::with(['user.getForm.prodi', 'registrationFee', 'installments', 'nimIssuedBy'])->find($id);
        
        if ($payment) {
            // Regular student
            $paidTotal = $payment->installments()->where('status', 'paid')->sum('amount');
            $remaining = max(0, $payment->total_amount - $paidTotal);
            $status = $remaining <= 0 ? 'completed' : ($paidTotal > 0 ? 'partial' : 'pending');

            if ($payment->paid_amount != $paidTotal || $payment->remaining_amount != $remaining || $payment->status !== $status) {
                $payment->update([
                    'paid_amount' => $paidTotal,
                    'remaining_amount' => $remaining,
                    'status' => $status,
                ]);
                $payment->refresh();
            }

            return Inertia::render('Admin/StudentNim/Show', [
                'payment' => [
                    'id' => $payment->id,
                    'type' => 'regular',
                    'payment_type' => $payment->payment_type,
                    'total_amount' => $payment->total_amount,
                    'paid_amount' => $payment->paid_amount,
                    'remaining_amount' => $payment->remaining_amount,
                    'status' => $payment->status,
                    'nim_issued' => $payment->nim_issued,
                    'nim' => $payment->nim,
                    'nim_issued_at' => $payment->nim_issued_at,
                    'payment_progress' => $payment->payment_progress,
                    'is_fully_paid' => $payment->is_fully_paid,
                    'can_issue_nim' => $payment->can_issue_nim,
                    'formatted_total_amount' => $payment->formatted_total_amount,
                    'formatted_paid_amount' => $payment->formatted_paid_amount,
                    'formatted_remaining_amount' => $payment->formatted_remaining_amount,
                    'notes' => $payment->notes,
                    'created_at' => $payment->created_at,
                    'user' => [
                        'id' => $payment->user->id,
                        'name' => $payment->user->name,
                        'email' => $payment->user->email,
                        'nim' => $payment->user->nim,
                        'prodi' => $payment->user->getForm && $payment->user->getForm->prodi ? [
                            'id' => $payment->user->getForm->prodi->id,
                            'nama_prodi' => $payment->user->getForm->prodi->nama_prodi,
                            'jenjang' => $payment->user->getForm->prodi->jenjang,
                            'kode_jurusan' => $payment->user->getForm->prodi->kode_jurusan,
                        ] : null,
                    ],
                    'registration_fee' => [
                        'id' => $payment->registrationFee->id,
                        'program_name' => $payment->registrationFee->program_name,
                        'program_code' => $payment->registrationFee->program_code,
                        'total_fee' => $payment->registrationFee->total_fee,
                        'allow_installments' => $payment->registrationFee->allow_installments,
                        'max_installments' => $payment->registrationFee->max_installments,
                        'down_payment' => $payment->registrationFee->down_payment,
                    ],
                    'nim_issued_by' => $payment->nimIssuedBy ? [
                        'id' => $payment->nimIssuedBy->id,
                        'name' => $payment->nimIssuedBy->name,
                        'email' => $payment->nimIssuedBy->email,
                    ] : null,
                ],
                'installments' => $payment->installments->map(function ($installment) {
                    return [
                        'id' => $installment->id,
                        'installment_number' => $installment->installment_number,
                        'amount' => $installment->amount,
                        'due_date' => $installment->due_date,
                        'paid_date' => $installment->paid_date,
                        'status' => $installment->status,
                        'description' => $installment->description,
                        'formatted_amount' => $installment->formatted_amount,
                        'payment_proof' => $installment->payment_proof,
                    ];
                })
            ]);
        } else {
            // Try to find as user (scholarship student)
            $user = \App\Models\User::with(['getForm.prodi', 'scholarshipApplications.scholarship'])->find($id);
            
            if (!$user) {
                abort(404, 'Data tidak ditemukan');
            }

            $latestApplication = $user->scholarshipApplications
                ->where('status', 'approved')
                ->filter(function ($app) {
                    return !$app->scholarship->is_kip; // Exclude KIP scholarships
                })
                ->first();

            return Inertia::render('Admin/StudentNim/Show', [
                'payment' => [
                    'id' => $user->id,
                    'type' => 'scholarship',
                    'payment_type' => 'scholarship',
                    'total_amount' => 0,
                    'paid_amount' => 0,
                    'remaining_amount' => 0,
                    'status' => 'completed',
                    'nim_issued' => $user->nim ? true : false,
                    'nim' => $user->nim,
                    'nim_issued_at' => null,
                    'payment_progress' => 100,
                    'is_fully_paid' => true,
                    'can_issue_nim' => true,
                    'formatted_total_amount' => 'Rp 0',
                    'formatted_paid_amount' => 'Rp 0',
                    'formatted_remaining_amount' => 'Rp 0',
                    'notes' => 'Mahasiswa beasiswa - bebas biaya registrasi',
                    'created_at' => $latestApplication->created_at ?? $user->created_at,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'nim' => $user->nim,
                        'prodi' => $user->getForm && $user->getForm->prodi ? [
                            'id' => $user->getForm->prodi->id,
                            'nama_prodi' => $user->getForm->prodi->nama_prodi,
                            'jenjang' => $user->getForm->prodi->jenjang,
                            'kode_jurusan' => $user->getForm->prodi->kode_jurusan,
                        ] : null,
                    ],
                    'registration_fee' => [
                        'id' => null,
                        'program_name' => $latestApplication->scholarship->name ?? 'Beasiswa',
                        'program_code' => 'SCHOLARSHIP',
                        'total_fee' => 0,
                        'allow_installments' => false,
                        'max_installments' => 0,
                        'down_payment' => 0,
                    ],
                    'scholarship' => [
                        'name' => $latestApplication->scholarship->name ?? 'Beasiswa',
                        'type' => $latestApplication->scholarship->type ?? 'full',
                    ],
                    'nim_issued_by' => null,
                ],
                'installments' => collect()
            ]);
        }
    }
}
