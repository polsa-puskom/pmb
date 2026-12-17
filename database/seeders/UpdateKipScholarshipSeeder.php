<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;

class UpdateKipScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        // Update beasiswa yang mengandung kata "KIP" menjadi beasiswa KIP
        Scholarship::where('name', 'LIKE', '%KIP%')
            ->orWhere('name', 'LIKE', '%kip%')
            ->update(['is_kip' => true]);

        $this->command->info('Beasiswa KIP berhasil diupdate!');
    }
}
