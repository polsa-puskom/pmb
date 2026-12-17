<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY registration_path ENUM('regular','scholarship','prestasi','karyawan') NOT NULL DEFAULT 'regular'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY registration_path ENUM('regular','scholarship') NOT NULL DEFAULT 'regular'");
    }
};
