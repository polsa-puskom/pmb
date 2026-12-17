<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;

class CreateKipScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah beasiswa KIP sudah ada
        $kipScholarship = Scholarship::where('is_kip', true)->first();
        
        if (!$kipScholarship) {
            // Buat beasiswa KIP baru
            Scholarship::create([
                'name' => 'Beasiswa KIP Kuliah POLSA',
                'description' => 'Program Kartu Indonesia Pintar (KIP) Kuliah adalah bantuan biaya pendidikan dari pemerintah bagi lulusan Sekolah Menengah Atas (SMA) atau sederajat yang memiliki potensi akademik baik tetapi memiliki keterbatasan ekonomi untuk melanjutkan studi ke Politeknik Sawunggalih Aji Purworejo.',
                'type' => 'full',
                'amount' => 0,
                'quota' => 50,
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'status' => 'active',
                'sponsor' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi',
                'is_kip' => true,
            ]);
            
            $this->command->info('Beasiswa KIP Kuliah berhasil dibuat!');
        } else {
            $this->command->info('Beasiswa KIP sudah ada: ' . $kipScholarship->name);
        }
        
        // Update beasiswa yang mengandung kata "KIP" menjadi beasiswa KIP
        $updated = Scholarship::where('name', 'LIKE', '%KIP%')
            ->orWhere('name', 'LIKE', '%kip%')
            ->where('is_kip', false)
            ->update(['is_kip' => true]);
            
        if ($updated > 0) {
            $this->command->info("$updated beasiswa lain berhasil diupdate menjadi beasiswa KIP!");
        }
    }
}