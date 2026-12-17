<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prodi;

class UpdateProdiNilaiMinimumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Set nilai minimum untuk ujian per prodi
        $prodiSettings = [
            'TEKNIK INFORMATIKA' => 75,
            'SISTEM INFORMASI' => 70,
            'TEKNIK KOMPUTER' => 75,
            'MANAJEMEN INFORMATIKA' => 70,
            'KOMPUTERISASI AKUNTANSI' => 65,
        ];

        foreach ($prodiSettings as $namaProdi => $nilaiMinimum) {
            Prodi::where('nama_prodi', $namaProdi)
                ->update(['nilai_dibawah' => $nilaiMinimum]);
        }

        // Set default 70 untuk prodi lainnya yang belum diatur
        Prodi::where('nilai_dibawah', 0)
            ->orWhereNull('nilai_dibawah')
            ->update(['nilai_dibawah' => 70]);

        $this->command->info('Nilai minimum ujian berhasil diatur untuk semua prodi');
    }
}