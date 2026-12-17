<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebSettings;

class UpdatePolsaWebSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Updating web settings to POLSA...');
        
        $webSettings = WebSettings::first();
        if (!$webSettings) {
            $webSettings = new WebSettings();
        }

        $webSettings->update([
            'name' => 'PMB POLSA',
            'site_name' => 'PMB Politeknik Sawunggalih Aji',
            'short_name' => 'PMB POLSA',
            'title_home' => 'Politeknik Sawunggalih Aji Purworejo',
            'title_dashboard' => 'PMB POLSA',
            'title_exam' => 'CBT POLSA',
            'institution_name' => 'Politeknik Sawunggalih Aji Purworejo',
            'institution_short_name' => 'POLSA',
            'institution_synopsis' => 'POLSA mempunyai tata nilai budaya akademik yang khas yaitu BERKARYA mempunyai makna bahwa setiap lulusan Politeknik Sawunggalih Aji harus memiliki kualifikasi berkarya untuk kemajuan bangsa',
            'institution_vision_mission' => 'Visi Politeknik Sawunggalih Aji adalah menjadi politeknik unggul yang menghasilkan lulusan kompeten dan berkarya. Misi meliputi pendidikan vokasi berkualitas, penelitian terapan, pengabdian masyarakat, dan kerjasama industri. Tujuannya menghasilkan lulusan siap kerja, karya inovasi terapan, pengabdian yang berdampak, dan kerjasama produktif dengan industri.',
            'institution_history' => 'Politeknik Sawunggalih Aji Purworejo (POLSA) adalah perguruan tinggi vokasi di Purworejo, Jawa Tengah, Indonesia. POLSA didirikan untuk menghasilkan tenaga ahli madya yang kompeten di bidangnya.',
            'footer' => '© 2025 Politeknik Sawunggalih Aji Purworejo.',
            'link_univ' => 'https://www.polsa.ac.id',
            'contact_telp' => '0275-321234',
            'contact_email' => 'info@polsa.ac.id',
            'contact_fax' => '0275-321235',
            'contact_address' => 'Jl. Magelang KM 7, Purworejo, Jawa Tengah 54111',
            'contact_maps' => 'https://www.google.com/maps/place/Purworejo,+Kabupaten+Purworejo,+Jawa+Tengah',
            'contact_maps_link' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.60373511808!2d109.94267!3d-7.7241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5f0b0b0b0b0b%3A0x0!2sPurworejo%2C+Kabupaten+Purworejo%2C+Jawa+Tengah!5e0!3m2!1sen!2sid!4v1234567890123',
            'contact_facebook' => 'https://www.facebook.com/PoliteknikSawunggalihAji',
            'contact_whatsapp' => '0275-321234',
            'contact_instagram' => 'https://www.instagram.com/polsa_purworejo',
            'contact_twitter' => 'https://www.twitter.com/polsa_official',
            'contact_youtube' => 'https://www.youtube.com/@PoliteknikSawunggalihAji',
            'payment_bank' => 'Bank BRI',
            'payment_account' => '0123-01-000456-78-9',
            'payment_name' => 'Politeknik Sawunggalih Aji Purworejo',
        ]);

        $this->command->info('Web settings updated successfully to POLSA!');
        $this->command->info('Institution: ' . $webSettings->institution_name);
        $this->command->info('Short Name: ' . $webSettings->institution_short_name);
    }
}