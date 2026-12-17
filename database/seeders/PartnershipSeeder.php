<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartnershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $partnerships = [
            [
                'name' => 'Test 1',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Test 2',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Test 3',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'test 4',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Bank Mandiri',
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Kementerian Pendidikan',
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($partnerships as $partnership) {
            \App\Models\Partnership::create($partnership);
        }

        $this->command->info('Partnership seeder completed successfully!');
    }
}
