<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('informasi_prodi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_prodi');
            $table->string('jenjang')->nullable();
            $table->string('akreditasi')->nullable();
            $table->string('fakultas')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('prospek_karir')->nullable();
            $table->json('keunggulan')->nullable();
            $table->json('fasilitas')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_prodi');
    }
};
