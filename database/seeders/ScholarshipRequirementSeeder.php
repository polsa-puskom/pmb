<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScholarshipRequirementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first scholarship to add requirements
        $scholarship = \App\Models\Scholarship::first();
        
        if ($scholarship) {
            $requirements = [
                [
                    'name' => 'Transkrip Nilai',
                    'description' => 'Transkrip nilai resmi dari institusi pendidikan',
                    'is_required' => true,
                    'file_types' => 'pdf,jpg,jpeg,png',
                    'max_size' => 2048,
                    'order' => 1
                ],
                [
                    'name' => 'Kartu Keluarga',
                    'description' => 'Fotokopi Kartu Keluarga yang masih berlaku',
                    'is_required' => true,
                    'file_types' => 'pdf,jpg,jpeg,png',
                    'max_size' => 2048,
                    'order' => 2
                ],
                [
                    'name' => 'Surat Keterangan Penghasilan',
                    'description' => 'Surat keterangan penghasilan orang tua dari kelurahan/desa',
                    'is_required' => true,
                    'file_types' => 'pdf,jpg,jpeg,png',
                    'max_size' => 2048,
                    'order' => 3
                ],
                [
                    'name' => 'Sertifikat Prestasi',
                    'description' => 'Sertifikat prestasi akademik atau non-akademik (jika ada)',
                    'is_required' => false,
                    'file_types' => 'pdf,jpg,jpeg,png',
                    'max_size' => 2048,
                    'order' => 4
                ],
                [
                    'name' => 'Surat Keterangan Tidak Mampu',
                    'description' => 'SKTM dari kelurahan/desa setempat',
                    'is_required' => true,
                    'file_types' => 'pdf,jpg,jpeg,png',
                    'max_size' => 2048,
                    'order' => 5
                ]
            ];

            foreach ($requirements as $requirement) {
                \App\Models\ScholarshipRequirement::create(array_merge($requirement, [
                    'scholarship_id' => $scholarship->id
                ]));
            }
        }
    }
}
