<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Inertia\Inertia;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        $response = parent::render($request, $e);

        // Handle 404 errors
        if ($response->getStatusCode() === 404) {
            // Check if request expects JSON or is an API request
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Resource not found',
                    'error' => 'Not Found',
                    'status' => 404
                ], 404);
            }

            // For Inertia requests (SPA)
            if ($request->header('X-Inertia')) {
                return Inertia::render('Errors/404', [
                    'status' => 404
                ])->toResponse($request)->setStatusCode(404);
            }

            // For regular web requests, use Blade view
            return response()->view('errors.404', [], 404);
        }

        // Handle other HTTP errors
        if (in_array($response->getStatusCode(), [500, 503, 403, 401])) {
            $status = $response->getStatusCode();
            
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => $this->getErrorMessage($status),
                    'error' => $this->getErrorTitle($status),
                    'status' => $status
                ], $status);
            }

            if ($request->header('X-Inertia')) {
                return Inertia::render('Errors/Generic', [
                    'status' => $status,
                    'message' => $this->getErrorMessage($status),
                    'title' => $this->getErrorTitle($status)
                ])->toResponse($request)->setStatusCode($status);
            }
        }

        return $response;
    }

    /**
     * Get error message based on status code
     */
    private function getErrorMessage($status)
    {
        $messages = [
            401 => 'Anda tidak memiliki akses untuk halaman ini.',
            403 => 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.',
            404 => 'Halaman yang Anda cari tidak ditemukan.',
            500 => 'Terjadi kesalahan server internal. Silakan coba lagi nanti.',
            503 => 'Layanan sedang dalam pemeliharaan. Silakan coba lagi nanti.'
        ];

        return $messages[$status] ?? 'Terjadi kesalahan yang tidak diketahui.';
    }

    /**
     * Get error title based on status code
     */
    private function getErrorTitle($status)
    {
        $titles = [
            401 => 'Tidak Terotorisasi',
            403 => 'Akses Ditolak',
            404 => 'Tidak Ditemukan',
            500 => 'Kesalahan Server',
            503 => 'Layanan Tidak Tersedia'
        ];

        return $titles[$status] ?? 'Kesalahan';
    }
}
