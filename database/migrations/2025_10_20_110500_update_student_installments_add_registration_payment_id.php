<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_installments', function (Blueprint $table) {
            if (!Schema::hasColumn('student_installments', 'registration_payment_id')) {
                $table->unsignedBigInteger('registration_payment_id')->nullable()->after('user_id');
                $table->foreign('registration_payment_id')
                    ->references('id')
                    ->on('student_registration_payments')
                    ->onDelete('cascade');
            }

            if (!Schema::hasColumn('student_installments', 'type')) {
                $table->string('type')->nullable()->after('registration_fee_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_installments', function (Blueprint $table) {
            if (Schema::hasColumn('student_installments', 'registration_payment_id')) {
                $table->dropForeign(['registration_payment_id']);
                $table->dropColumn('registration_payment_id');
            }

            if (Schema::hasColumn('student_installments', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};

