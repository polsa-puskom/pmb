<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RegistrationFee;

class UpdateRegistrationFeeInstallmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing registration fee to allow installments
        $registrationFee = RegistrationFee::first();
        
        if ($registrationFee) {
            $registrationFee->update([
                'allow_installments' => true,
                'max_installments' => 3, // 3 cicilan
                'down_payment' => 100000, // Uang muka 100rb
            ]);
            
            $this->command->info('Registration fee updated to allow 3 installments with 100k down payment');
        } else {
            $this->command->info('No registration fee found to update');
        }
    }
}