<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->json('study_programs')->nullable()->after('institution_cooperate');
        });

        // Seed default study programs
        DB::table('web_settings')->update([
            'study_programs' => json_encode([
                [
                    'name' => 'Teknik Informatika',
                    'degree' => 'S1',
                    'description' => 'Mempelajari ilmu komputer, pemrograman, dan teknologi informasi',
                    'icon' => 'fa-laptop-code',
                    'color' => 'blue',
                ],
                [
                    'name' => 'Akuntansi',
                    'degree' => 'S1',
                    'description' => 'Mempelajari ilmu keuangan, perpajakan, dan laporan keuangan',
                    'icon' => 'fa-calculator',
                    'color' => 'green',
                ],
                [
                    'name' => 'Bisnis Digital',
                    'degree' => 'S1',
                    'description' => 'Mempelajari strategi bisnis modern berbasis teknologi digital',
                    'icon' => 'fa-chart-line',
                    'color' => 'purple',
                ],
                [
                    'name' => 'Administrasi Bisnis',
                    'degree' => 'D3',
                    'description' => 'Mempelajari manajemen, administrasi, dan operasional bisnis',
                    'icon' => 'fa-briefcase',
                    'color' => 'orange',
                ],
                [
                    'name' => 'TRPL',
                    'degree' => 'D3',
                    'description' => 'Teknologi Rekayasa Perangkat Lunak untuk pengembangan software profesional',
                    'icon' => 'fa-code',
                    'color' => 'red',
                ],
            ]),
        ]);
    }

    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn('study_programs');
        });
    }
};
