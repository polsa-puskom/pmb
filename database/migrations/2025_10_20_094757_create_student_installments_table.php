<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('registration_fee_id')->constrained()->onDelete('cascade');
            $table->integer('installment_number'); // Cicilan ke-berapa (1, 2, 3, dst)
            $table->decimal('amount', 15, 2); // Jumlah yang harus dibayar untuk cicilan ini
            $table->date('due_date'); // Tanggal jatuh tempo
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->date('paid_date')->nullable(); // Tanggal pembayaran
            $table->string('payment_proof')->nullable(); // Bukti pembayaran
            $table->text('notes')->nullable(); // Catatan admin
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_installments');
    }
};