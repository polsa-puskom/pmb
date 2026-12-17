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
        Schema::table('scholarship_applications', function (Blueprint $table) {
            // Change gpa from decimal(3,2) to decimal(5,2) to accommodate 0-100 range
            $table->decimal('gpa', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholarship_applications', function (Blueprint $table) {
            // Revert back to original decimal(3,2)
            $table->decimal('gpa', 3, 2)->nullable()->change();
        });
    }
};
