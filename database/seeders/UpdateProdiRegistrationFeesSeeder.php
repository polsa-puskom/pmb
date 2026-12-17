<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prodi;

class UpdateProdiRegistrationFeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update biaya pendaftaran untuk semua prodi
        $prodis = [
            ['id' => 1, 'biaya_pendaftaran' => 300000], // Teknik Informatika
            ['id' => 2, 'biaya_pendaftaran' => 250000], // Sistem Informasi (jika ada)
        ];

        foreach ($prodis as $prodiData) {
            Prodi::where('id', $prodiData['id'])
                ->update(['biaya_pendaftaran' => $prodiData['biaya_pendaftaran']]);
        }

        // Atau update semua prodi dengan biaya default
        Prodi::where('biaya_pendaftaran', 0)
            ->update(['biaya_pendaftaran' => 300000]);

        $this->command->info('Biaya pendaftaran prodi berhasil diupdate');
    }
}