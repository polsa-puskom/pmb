<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tightenco\Ziggy\Ziggy;
use App\Models\WebSettings;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $webSettings = WebSettings::first();
        if ($webSettings) {
            $webSettings->brosur_url = $webSettings->getFirstMediaUrl('brosur') ?: null;
        }
        $user = $request->user();
        $form = $user?->getForm ?? null;
        $prodi = $form?->prodi ?? null;
        $exams = [
            'knowledge' => $form?->prodi?->tes_ujian ?? null,
            'health' => $form?->prodi?->tes_kesehatan ?? null,
            'interview' => $form?->prodi?->tes_wawancara ?? null,
        ];
        
        // Check if user has approved scholarship application
        $hasApprovedScholarship = false;
        if ($user) {
            $hasApprovedScholarship = $user->scholarshipApplications()
                ->where('status', 'approved')
                ->exists();
        }
        
        // Check registration payment status
        $registrationPayment = null;
        if ($user && method_exists($user, 'registrationPayment')) {
            try {
                $registrationPayment = $user->registrationPayment;
            } catch (\Exception $e) {
                // Ignore error if relation doesn't exist
                $registrationPayment = null;
            }
        }
        
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user?->only('id', 'phone', 'roles', 'name', 'email', 'email_verified_at', 'registration_path', 'created_at', 'updated_at', 'nim'),
                'form' => [
                    'already' => $form ? true : false,
                    'status' => $form?->status ?? null,
                    'end_status' => $form?->end_status ?? null,
                    'is_paid_registration' => $form?->is_paid_registration ?? null,
                ],
                'exams' => $exams,
                'scholarship' => [
                    'has_approved' => $hasApprovedScholarship,
                ],
                'registration_payment' => [
                    'exists' => $registrationPayment ? true : false,
                    'payment_type' => $registrationPayment?->payment_type ?? null,
                ],
            ],
            'ziggy' => fn() => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'flash' => [
                'alert' => $request->session()->get('alert'),
            ],
            'notifications' => $user?->notifications ?? null,
            'web_settings' => $webSettings,
        ];
    }
}
