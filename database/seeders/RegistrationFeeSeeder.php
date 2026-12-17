<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RegistrationFee;
use App\Models\Prodi;

class RegistrationFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all prodi
        $prodis = Prodi::all();

        foreach ($prodis as $prodi) {
            // Create registration fee for each prodi
            RegistrationFee::create([
                'prodi_id' => $prodi->id,
                'program_name' => $prodi->nama_prodi,
                'program_code' => $prodi->kode_prodi,
                'total_fee' => $this->getRegistrationFee($prodi->kode_prodi),
                'allow_installments' => true,
                'max_installments' => 3, // 3 cicilan
                'down_payment' => $this->getDownPayment($prodi->kode_prodi),
                'description' => "Biaya registrasi untuk program studi {$prodi->nama_prodi}",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function getRegistrationFee($kodeProdi)
    {
        // Set different fees based on program
        $fees = [
            'TI' => 5000000,    // Teknik Informatika
            'SI' => 4500000,    // Sistem Informasi
            'TK' => 4800000,    // Teknik Komputer
            'MI' => 4200000,    // Manajemen Informatika
            'KA' => 4000000,    // Komputerisasi Akuntansi
        ];

        return $fees[$kodeProdi] ?? 4500000; // Default 4.5 juta
    }

    private function getDownPayment($kodeProdi)
    {
        // Down payment 30% of total fee
        $totalFee = $this->getRegistrationFee($kodeProdi);
        return $totalFee * 0.3;
    }
}