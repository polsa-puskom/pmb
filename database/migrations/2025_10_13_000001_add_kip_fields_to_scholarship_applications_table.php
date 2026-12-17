<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->string('kip_registration_number')->nullable()->after('additional_info');
            $table->string('kip_nama')->nullable()->after('kip_registration_number');
            $table->string('kip_jenjang')->nullable()->after('kip_nama');
            $table->string('kip_prodi')->nullable()->after('kip_jenjang');
            $table->string('kip_whatsapp')->nullable()->after('kip_prodi');
        });
    }

    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            $table->dropColumn([
                'kip_registration_number',
                'kip_nama',
                'kip_jenjang',
                'kip_prodi',
                'kip_whatsapp'
            ]);
        });
    }
};
