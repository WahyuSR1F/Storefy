<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database {--retry=3 : Number of retry attempts}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a daily database backup with retry and verification';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService): int
    {
        $this->info('Creating database backup...');

        $retryAttempts = (int) $this->option('retry');
        $attempt = 0;

        while ($attempt < $retryAttempts) {
            try {
                $filename = $backupService->createBackup();

                if ($filename) {
                    $this->info("✓ Backup created successfully: {$filename}");

                    // Verify backup
                    $filepath = $backupService->getBackup($filename);
                    if ($filepath && file_exists($filepath) && filesize($filepath) > 0) {
                        $size = filesize($filepath);
                        $this->info("✓ Backup verified: {$filename} (".$this->formatSize($size).')');

                        return self::SUCCESS;
                    }
                }
            } catch (\Exception $e) {
                $this->error("✗ Backup attempt {$attempt} failed: {$e->getMessage()}");
            }

            $attempt++;
            if ($attempt < $retryAttempts) {
                $this->info("Retrying... ({$attempt}/{$retryAttempts})");
                sleep(1);
            }
        }

        $this->error("✗ Backup failed after {$retryAttempts} attempts.");

        return self::FAILURE;
    }

    /**
     * Format file size to human readable format.
     */
    protected function formatSize(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1024 * 1024) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / (1024 * 1024), 1).' MB';
    }
}
