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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('amount', 15, 2)->nullable();
            $table->integer('quota')->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->json('requirements')->nullable();
            $table->enum('type', ['full', 'partial', 'monthly'])->default('partial');
            $table->enum('status', ['active', 'inactive', 'closed'])->default('active');
            $table->string('sponsor')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
