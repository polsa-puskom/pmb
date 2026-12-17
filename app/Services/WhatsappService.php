<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function kirim($nomor, $pesan): bool
    {
        $apiUrl = config('whatsapp.api_url');
        $apiKey = config('whatsapp.api_key');

        if (! $apiUrl) {
            Log::error('SYSTEM_ERROR: WA_API_URL tidak dikonfigurasi.');
            return false;
        }

        try {
            $nomor = self::formatNomor($nomor);

            $response = Http::withHeaders([
                'x-api-key'    => $apiKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl, [
                'number'  => $nomor,
                'message' => $pesan,
            ]);

            if (! $response->successful()) {
                Log::error('WA API gagal', [
                    'number'   => $nomor,
                    'message'  => trim($pesan),
                    'status'   => $response->status(),
                    'response' => $response->body(),
                ]);
            }

            return $response->successful();

        } catch (\Throwable $e) {
            Log::error('Kirim WA gagal: ' . $e->getMessage(), [
                'number' => $nomor ?? null,
                'pesan'  => $pesan ?? null,
                'trace'  => $e->getTraceAsString(),
            ]);

            return false;
        }
    }

    public static function kirimDenganFile($nomor, $pesan, $filePath = null): bool
    {
        $apiUrl = config('whatsapp.api_url');
        $apiKey = config('whatsapp.api_key');

        if (! $apiUrl) {
            Log::error('SYSTEM_ERROR: WA_API_URL tidak dikonfigurasi.');
            return false;
        }

        $nomor = self::formatNomor($nomor);

        $request = Http::withHeaders([
            'x-api-key' => $apiKey,
        ]);

        if ($filePath && file_exists($filePath)) {
            $response = $request->attach(
                'file',
                file_get_contents($filePath),
                basename($filePath)
            )->post($apiUrl, [
                'number'  => $nomor,
                'message' => $pesan,
            ]);
        } else {
            $response = $request->post($apiUrl, [
                'number'  => $nomor,
                'message' => $pesan,
            ]);
        }

        return $response->successful();
    }

    private static function formatNomor($nomor): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (substr($nomor, 0, 1) === '0') {
            return '62' . substr($nomor, 1);
        }

        if (substr($nomor, 0, 2) === '62') {
            return $nomor;
        }

        return '62' . $nomor;
    }
}
