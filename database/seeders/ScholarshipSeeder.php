<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;
use Carbon\Carbon;

class ScholarshipSeeder extends Seeder
{
    public function run()
    {
        $scholarships = [
            [
                'name' => 'Beasiswa Prestasi Akademik POLSA',
                'description' => 'Beasiswa untuk mahasiswa berprestasi dengan IPK minimal 3.5. Program ini memberikan bantuan biaya pendidikan penuh untuk mahasiswa yang menunjukkan keunggulan akademik dan memiliki potensi untuk berkembang.',
                'amount' => 5000000,
                'quota' => 10,
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(30),
                'requirements' => [
                    'IPK minimal 3.5',
                    'Surat keterangan tidak mampu dari kelurahan',
                    'Fotokopi kartu keluarga',
                    'Surat keterangan penghasilan orang tua',
                    'Transkrip nilai semester terakhir'
                ],
                'type' => 'partial',
                'status' => 'active',
                'sponsor' => 'POLSA',
                'terms_conditions' => 'Penerima beasiswa wajib mempertahankan IPK minimal 3.0 setiap semester dan mengikuti kegiatan kemahasiswaan yang ditetapkan oleh kampus.'
            ],
            [
                'name' => 'Beasiswa Bantuan Pendidikan Yayasan Pendidikan',
                'description' => 'Program bantuan pendidikan untuk mahasiswa dari keluarga kurang mampu. Beasiswa ini bertujuan membantu mahasiswa menyelesaikan pendidikan tanpa terbebani biaya.',
                'amount' => 3000000,
                'quota' => 20,
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(45),
                'requirements' => [
                    'Surat keterangan tidak mampu',
                    'Penghasilan orang tua maksimal Rp 3.000.000',
                    'Fotokopi kartu keluarga',
                    'Surat keterangan sehat',
                    'Surat rekomendasi dari sekolah asal'
                ],
                'type' => 'partial',
                'status' => 'active',
                'sponsor' => 'Yayasan Pendidikan',
                'terms_conditions' => 'Penerima beasiswa tidak diperbolehkan mengundurkan diri dari program studi dan wajib menyelesaikan pendidikan tepat waktu.'
            ],
            [
                'name' => 'Beasiswa Penuh Unggulan Bank Mandiri',
                'description' => 'Beasiswa penuh untuk mahasiswa berprestasi tinggi dengan latar belakang ekonomi kurang mampu. Program unggulan yang memberikan bantuan biaya pendidikan, biaya hidup, dan program pengembangan diri.',
                'amount' => 15000000,
                'quota' => 5,
                'start_date' => Carbon::now()->subDays(15),
                'end_date' => Carbon::now()->addDays(20),
                'requirements' => [
                    'IPK minimal 3.7',
                    'Juara 1-3 kompetisi tingkat nasional/internasional',
                    'Surat keterangan tidak mampu',
                    'Essay motivasi minimal 500 kata',
                    'Sertifikat prestasi akademik/non-akademik'
                ],
                'type' => 'full',
                'status' => 'active',
                'sponsor' => 'Bank Mandiri',
                'terms_conditions' => 'Penerima beasiswa wajib menjadi brand ambassador Bank Mandiri selama masa studi dan berkomitmen bekerja di Bank Mandiri minimal 2 tahun setelah lulus.'
            ],
            [
                'name' => 'Beasiswa KIP Kuliah 2024',
                'description' => 'Program Kartu Indonesia Pintar Kuliah untuk mahasiswa dari keluarga kurang mampu yang memiliki potensi akademik baik. Program pemerintah untuk pemerataan akses pendidikan tinggi.',
                'amount' => null, // Tidak ditentukan karena tergantung kebijakan
                'quota' => 50,
                'start_date' => Carbon::now()->subDays(20),
                'end_date' => Carbon::now()->addDays(60),
                'requirements' => [
                    'Penerima Program Keluarga Harapan (PKH)',
                    'Pemegang Kartu Keluarga Sejahtera (KKS)',
                    'Dari panti asuhan/panti sosial',
                    'Dari keluarga peserta Program Keluarga Harapan',
                    'Memiliki potensi akademik baik'
                ],
                'type' => 'full',
                'status' => 'active',
                'sponsor' => 'Kemendikbud',
                'terms_conditions' => 'Penerima KIP Kuliah wajib menyelesaikan studi tepat waktu dan tidak diperbolehkan pindah program studi tanpa persetujuan.'
            ],
            [
                'name' => 'Beasiswa Penelitian Mahasiswa',
                'description' => 'Beasiswa khusus untuk mahasiswa yang aktif dalam kegiatan penelitian dan pengembangan ilmu pengetahuan. Program ini mendukung mahasiswa untuk mengembangkan kemampuan riset.',
                'amount' => 2500000,
                'quota' => 15,
                'start_date' => Carbon::now()->addDays(5),
                'end_date' => Carbon::now()->addDays(50),
                'requirements' => [
                    'Sedang atau pernah terlibat dalam penelitian',
                    'IPK minimal 3.25',
                    'Proposal penelitian',
                    'Surat rekomendasi dari dosen pembimbing',
                    'Portfolio kegiatan penelitian'
                ],
                'type' => 'monthly',
                'status' => 'active',
                'sponsor' => 'POLSA',
                'terms_conditions' => 'Penerima beasiswa wajib mempresentasikan hasil penelitian di forum ilmiah dan mempublikasikan hasil penelitian.'
            ]
        ];

        foreach ($scholarships as $scholarship) {
            Scholarship::create($scholarship);
        }
    }
}