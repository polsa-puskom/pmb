<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanupOrphanedDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Cleaning up orphaned data...');
        
        // Disable foreign key checks temporarily
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        try {
            // Clean up orphaned payment records
            $orphanedPayments = DB::select('
                SELECT COUNT(*) as count 
                FROM payment 
                WHERE user_id NOT IN (SELECT id FROM users)
            ');
            
            if ($orphanedPayments[0]->count > 0) {
                $this->command->info("Found {$orphanedPayments[0]->count} orphaned payment records. Cleaning up...");
                
                DB::statement('
                    DELETE FROM payment 
                    WHERE user_id NOT IN (SELECT id FROM users)
                ');
                
                $this->command->info('Orphaned payment records cleaned up.');
            } else {
                $this->command->info('No orphaned payment records found.');
            }
            
            // Clean up other potential orphaned records
            $tables = [
                'forms' => 'user_id',
                'scholarship_applications' => 'user_id',
                'exam_histories' => 'user_id',
                'medical_check_up' => 'user_id',
                'interview' => 'user_id',
            ];
            
            foreach ($tables as $table => $column) {
                if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                    $orphaned = DB::select("
                        SELECT COUNT(*) as count 
                        FROM {$table} 
                        WHERE {$column} NOT IN (SELECT id FROM users)
                    ");
                    
                    if ($orphaned[0]->count > 0) {
                        $this->command->info("Found {$orphaned[0]->count} orphaned records in {$table}. Cleaning up...");
                        
                        DB::statement("
                            DELETE FROM {$table} 
                            WHERE {$column} NOT IN (SELECT id FROM users)
                        ");
                        
                        $this->command->info("Orphaned records in {$table} cleaned up.");
                    }
                }
            }
            
        } finally {
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
        
        $this->command->info('Data cleanup completed!');
    }
}