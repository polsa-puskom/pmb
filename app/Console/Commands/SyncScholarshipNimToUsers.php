<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ScholarshipApplication;

class SyncScholarshipNimToUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scholarship:sync-nim';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync NIM from scholarship_applications to users table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting NIM synchronization...');

        // Get all scholarship applications that have NIM but user doesn't
        $applications = ScholarshipApplication::with('user')
            ->whereNotNull('nim')
            ->whereHas('user', function ($query) {
                $query->whereNull('nim');
            })
            ->get();

        if ($applications->isEmpty()) {
            $this->info('No NIM synchronization needed. All users already have their NIM.');
            return;
        }

        $this->info("Found {$applications->count()} users that need NIM synchronization.");

        $synced = 0;
        foreach ($applications as $application) {
            try {
                $application->user->update([
                    'nim' => $application->nim
                ]);
                
                $this->line("✓ Synced NIM {$application->nim} to user {$application->user->name}");
                $synced++;
            } catch (\Exception $e) {
                $this->error("✗ Failed to sync NIM for user {$application->user->name}: {$e->getMessage()}");
            }
        }

        $this->info("Synchronization completed. {$synced} NIMs synced successfully.");
    }
}
