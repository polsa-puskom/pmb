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
        Schema::create('student_registration_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('registration_fee_id')->constrained()->onDelete('cascade');
            $table->enum('payment_type', ['full', 'installment']); // Jenis pembayaran
            $table->decimal('total_amount', 15, 2); // Total yang harus dibayar
            $table->decimal('paid_amount', 15, 2)->default(0); // Yang sudah dibayar
            $table->decimal('remaining_amount', 15, 2); // Sisa yang harus dibayar
            $table->enum('status', ['pending', 'partial', 'completed', 'cancelled'])->default('pending');
            $table->boolean('nim_issued')->default(false); // Apakah NIM sudah diberikan
            $table->string('nim')->nullable(); // NIM yang diberikan
            $table->timestamp('nim_issued_at')->nullable(); // Kapan NIM diberikan
            $table->foreignId('nim_issued_by')->nullable()->constrained('users'); // Admin yang memberikan NIM
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->timestamps();
            
            // Index untuk performa
            $table->index(['user_id', 'status']);
            $table->index(['payment_type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_registration_payments');
    }
};
