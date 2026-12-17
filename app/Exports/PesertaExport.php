<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class PesertaExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */

    protected $filteredData;

    public function __construct($filteredData)
    {
        Log::info('PesertaExport - Received data count:', ['count' => count($filteredData ?? [])]);
        $this->filteredData = $filteredData ?? [];
    }

    public function collection()
    {
        return collect($this->filteredData)->map(function ($item) {
            try {
            // Determine religion code
            $religion_code = '';
            $religion = $item['get_form']['religion'] ?? '';
            switch ($religion) {
                case 'Islam': $religion_code = '1'; break;
                case 'Kristen': $religion_code = '2'; break;
                case 'Katholik': $religion_code = '3'; break;
                case 'Hindu': $religion_code = '4'; break;
                case 'Budha': $religion_code = '5'; break;
                case 'Khonghucu': $religion_code = '6'; break;
                default: $religion_code = '1'; break; // Default to Islam
            }

            // Determine student type and payment amount
            $studentType = 'Reguler';
            $amount = 0;
            $paymentType = '1'; // Default: Regular payment

            // Check if scholarship student
            if (isset($item['scholarship_applications']) && is_array($item['scholarship_applications'])) {
                foreach ($item['scholarship_applications'] as $application) {
                    if ($application['status'] === 'approved') {
                        if ($application['scholarship']['is_kip']) {
                            $studentType = 'Beasiswa KIP';
                            $paymentType = '3'; // KIP scholarship
                        } else {
                            $studentType = 'Beasiswa Reguler';
                            $paymentType = '2'; // Regular scholarship
                        }
                        $amount = 0; // Scholarship students don't pay
                        break;
                    }
                }
            }
            
            // Check if regular student with payment
            if ($studentType === 'Reguler' && isset($item['registration_payment'])) {
                $payment = $item['registration_payment'];
                if ($payment['status'] === 'completed') {
                    $amount = $payment['total_amount'] ?? 0;
                }
            }

            return [
                $item['nim'] ?? $item['get_form']['nim'] ?? 
                    (isset($item['scholarship_applications'][0]['nim']) ? $item['scholarship_applications'][0]['nim'] : ''),
                $item['name'] ?? '',
                $item['get_form']['birth_place_city'] ?? '',
                $item['get_form']['birth_date'] ?? '',
                $item['get_form']['gender'] ?? '',
                "'" . ($item['get_form']['national_id'] ?? ''),
                $religion_code,
                "'" . ($item['get_form']['education_number'] ?? ''),
                '12', // Jalur Pendaftaran
                '', // NPWP
                'INDONESIA',
                '1', // Jenis Pendaftaran
                '', // Tanggal Masuk Kuliah
                '', // Mulai Semester
                '', // Jalan
                $item['get_form']['rt'] ?? '',
                $item['get_form']['rw'] ?? '',
                '', // Nama Dusun
                $item['get_form']['address'] ?? '',
                "'000000", // Kecamatan
                $item['get_form']['postal_code'] ?? '',
                '', // Jenis Tinggal
                '', // Alat Transportasi
                '', // Telp Rumah
                $item['get_form']['phone_number'] ?? '',
                $item['email'] ?? '',
                '0', // Terima KPS
                '', // No KPS
                '', // NIK Ayah
                $item['get_form']['father_name'] ?? '',
                '', // Tanggal Lahir Ayah
                '', // Pendidikan Ayah
                '', // Pekerjaan Ayah
                '', // Penghasilan Ayah
                '', // NIK Ibu
                $item['get_form']['mother_name'] ?? '',
                '', // Tanggal Lahir Ibu
                '', // Pendidikan Ibu
                '', // Pekerjaan Ibu
                '', // Penghasilan Ibu
                '', // Nama Wali
                '', // Tanggal Lahir Wali
                '', // Pendidikan Wali
                '', // Pekerjaan Wali
                '', // Penghasilan Wali
                $item['get_form']['prodi']['kode_jurusan'] ?? 
                    (isset($item['scholarship_applications'][0]['kip_prodi']) ? 'KIP' : ''),
                $item['get_form']['prodi']['nama_prodi'] ?? 
                    (isset($item['scholarship_applications'][0]['kip_prodi']) ? $item['scholarship_applications'][0]['kip_prodi'] : ''),
                '', // SKS Diakui
                '', // Kode PT Asal
                '', // Nama PT Asal
                '', // Kode Prodi Asal
                '', // Nama Prodi Asal
                $paymentType, // Jenis Pembiayaan
                $amount, // Jumlah Biaya Masuk
                $studentType, // Status Mahasiswa (kolom tambahan)
            ];
            } catch (\Exception $e) {
                Log::error('PesertaExport - Error processing item:', [
                    'error' => $e->getMessage(),
                    'item_id' => $item['id'] ?? 'unknown'
                ]);
                
                // Return basic data if error occurs
                return [
                    $item['nim'] ?? '',
                    $item['name'] ?? 'Error',
                    '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'Error'
                ];
            }
        });
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'NIK',
            'Agama',
            'NISN',
            'Jalur Pendaftaran',
            'NPWP',
            'Kewarganegaraan',
            'Jenis Pendaftaran',
            'Tanggal Masuk Kuliah',
            'Mulai Semester',
            'Jalan',
            'RT',
            'RW',
            'Nama Dusun',
            'Kelurahan',
            'Kecamatan',
            'Kode Pos',
            'Jenis Tinggal',
            'Alat Transportasi',
            'Telp Rumah',
            'No HP',
            'Email',
            'Terima KPS',
            'No KPS',
            'NIK Ayah',
            'Nama Ayah',
            'Tanggal Lahir Ayah',
            'Pendidikan Ayah',
            'Pekerjaan Ayah',
            'Penghasilan Ayah',
            'NIK Ibu',
            'Nama Ibu',
            'Tanggal Lahir Ibu',
            'Pendidikan Ibu',
            'Pekerjaan Ibu',
            'Penghasilan Ibu',
            'Nama Wali',
            'Tanggal Lahir Wali',
            'Pendidikan Wali',
            'Pekerjaan Wali',
            'Penghasilan Wali',
            'Kode Prodi',
            'Nama Prodi',
            'SKS Diakui',
            'Kode PT Asal',
            'Nama PT Asal',
            'Kode Prodi Asal',
            'Nama Prodi Asal',
            'Jenis Pembiayaan',
            'Jumlah Biaya Masuk',
            'Status Mahasiswa',
        ];
    }
}
