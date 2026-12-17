<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('prodi', function (Blueprint $table) {
            // Remove biaya_registrasi column since we now have dedicated registration_fees table
            $table->dropColumn('biaya_registrasi');
        });
    }

    public function down()
    {
        Schema::table('prodi', function (Blueprint $table) {
            // Add back biaya_registrasi column if rollback is needed
            $table->decimal('biaya_registrasi', 15, 2)->default(0)->after('biaya_pendaftaran');
        });
    }
};