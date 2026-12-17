<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            // Check if payment table exists
            if (Schema::hasTable('payment')) {
                // Remove orphaned payment records (payments without valid user_id)
                DB::statement('
                    DELETE FROM payment 
                    WHERE user_id NOT IN (SELECT id FROM users)
                ');
                
                // Drop existing foreign key constraint if it exists
                try {
                    Schema::table('payment', function (Blueprint $table) {
                        $table->dropForeign(['user_id']);
                    });
                } catch (Exception $e) {
                    // Foreign key might not exist, continue
                }
                
                // Recreate the foreign key constraint with proper cascade options
                Schema::table('payment', function (Blueprint $table) {
                    $table->foreign('user_id')
                          ->references('id')
                          ->on('users')
                          ->onDelete('cascade')
                          ->onUpdate('cascade');
                });
            }
        } finally {
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            if (Schema::hasTable('payment')) {
                Schema::table('payment', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
                
                // Recreate original constraint without cascade
                Schema::table('payment', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users');
                });
            }
        } finally {
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
};