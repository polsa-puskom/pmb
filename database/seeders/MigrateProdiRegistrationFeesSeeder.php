<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Prodi;
use App\Models\RegistrationFee;

class MigrateProdiRegistrationFeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all prodi data before the column was dropped
        // This seeder should be run before the migration that drops the column
        
        $this->command->info('Migrating registration fees from prodi table to registration_fees table...');
        
        // Check if there are any prodi records that might have had biaya_registrasi
        $prodis = Prodi::all();
        
        foreach ($prodis as $prodi) {
            // Check if registration fee already exists for this prodi
            $existingFee = RegistrationFee::where('prodi_id', $prodi->id)->first();
            
            if (!$existingFee) {
                // Create registration fee record for this prodi
                // Since the column is already dropped, we'll create with default values
                RegistrationFee::create([
                    'prodi_id' => $prodi->id,
                    'total_fee' => 300000, // Default fee 300k, admin can update later
                    'allow_installments' => false,
                    'max_installments' => 1,
                    'down_payment' => null,
                    'description' => 'Biaya registrasi default - silakan update sesuai kebutuhan',
                    'is_active' => true,
                ]);
                
                $this->command->info("Created registration fee record for: {$prodi->nama_prodi}");
            }
        }
        
        $this->command->info('Migration completed!');
    }
}