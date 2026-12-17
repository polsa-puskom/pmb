<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('web_settings', function (Blueprint $table) {
            $table->id();

            // Site
            $table->string('name')->nullable();
            $table->string('site_name')->nullable();
            $table->string('short_name')->nullable();
            $table->string('title_home')->nullable();
            $table->string('title_dashboard')->nullable();
            $table->string('title_exam')->nullable();

            // Institution
            $table->string('institution_name')->nullable();
            $table->string('institution_short_name')->nullable();
            $table->string('institution_synopsis')->nullable();
            $table->text('institution_vision_mission')->nullable();
            $table->text('institution_history')->nullable();
            $table->json('institution_superioty')->nullable();
            $table->json('institution_cooperate')->nullable();

            // Footer
            $table->text('footer')->nullable();
            $table->string('link_univ')->nullable();

            // Contact
            $table->string('contact_telp')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_fax')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('contact_maps')->nullable();
            $table->string('contact_maps_link')->nullable();
            $table->string('contact_facebook')->nullable();
            $table->string('contact_whatsapp')->nullable();
            $table->string('contact_instagram')->nullable();
            $table->string('contact_twitter')->nullable();
            $table->string('contact_youtube')->nullable();

            // Payment
            $table->string('payment_bank')->nullable();
            $table->string('payment_account')->nullable();
            $table->string('payment_name')->nullable();


            $table->timestamps();
        });

        DB::table('web_settings')->insert([
            'name' => 'PMB POLSA',
            'site_name' => 'PMB Politeknik Sawunggalih Aji',
            'short_name' => 'PMB POLSA',
            'institution_name' => 'Politeknik Sawunggalih Aji Purworejo',
            'institution_short_name' => 'POLSA',
            'institution_synopsis' => 'POLSA mempunyai tata nilai budaya akademik yang khas yaitu BERKARYA mempunyai makna bahwa setiap lulusan Politeknik Sawunggalih Aji harus memiliki kualifikasi berkarya untuk kemajuan bangsa',
            'institution_vision_mission' => 'Visi Politeknik Sawunggalih Aji adalah menjadi politeknik unggul yang menghasilkan lulusan kompeten dan berkarya. Misi meliputi pendidikan vokasi berkualitas, penelitian terapan, pengabdian masyarakat, dan kerjasama industri. Tujuannya menghasilkan lulusan siap kerja, karya inovasi terapan, pengabdian yang berdampak, dan kerjasama produktif dengan industri.',
            'institution_history' => 'Politeknik Sawunggalih Aji Purworejo (POLSA) adalah perguruan tinggi vokasi di Purworejo, Jawa Tengah, Indonesia. POLSA didirikan untuk menghasilkan tenaga ahli madya yang kompeten di bidangnya.',
            'institution_superioty' => json_encode([]),
            'institution_cooperate' => json_encode([]),
            'title_home' => 'Politeknik Sawunggalih Aji Purworejo',
            'title_dashboard' => 'PMB POLSA',
            'title_exam' => 'CBT POLSA',
            'footer' => '© 2025 Politeknik Sawunggalih Aji Purworejo.',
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
            'link_univ' => 'https://www.polsa.ac.id',
            'payment_bank' => 'Bank BRI',
            'payment_account' => '0123-01-000456-78-9',
            'payment_name' => 'Politeknik Sawunggalih Aji Purworejo',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_settings');
    }
};
