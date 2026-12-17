<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scholarship_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama dokumen (e.g., "Transkrip Nilai")
            $table->text('description')->nullable(); // Deskripsi dokumen
            $table->boolean('is_required')->default(true); // Wajib atau opsional
            $table->string('file_types')->default('pdf,jpg,jpeg,png'); // Tipe file yang diizinkan
            $table->integer('max_size')->default(2048); // Ukuran maksimal dalam KB
            $table->integer('order')->default(0); // Urutan tampil
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_requirements');
    }
};
