<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('registration_fees', function (Blueprint $table) {
            $table->id();
            $table->string('program_name'); // Nama program/prodi
            $table->string('program_code')->nullable(); // Kode program
            $table->decimal('total_fee', 15, 2); // Total biaya registrasi
            $table->boolean('allow_installments')->default(false); // Apakah bisa dicicil
            $table->integer('max_installments')->default(1); // Maksimal berapa kali cicilan
            $table->decimal('down_payment', 15, 2)->nullable(); // Uang muka (jika ada)
            $table->text('description')->nullable(); // Deskripsi tambahan
            $table->boolean('is_active')->default(true); // Status aktif
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('registration_fees');
    }
};