<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('prodi')->nullable();
            $table->string('tahun_lulus')->nullable();
            $table->string('karir')->nullable();       // jabatan/pekerjaan
            $table->string('perusahaan')->nullable();  // tempat kerja
            $table->text('testimoni')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
