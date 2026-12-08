<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class RestoreDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:restore {filename : The backup filename to restore} {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore database from a backup file';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService): int
    {
        $filename = $this->argument('filename');

        // Check if backup exists
        $backup = $backupService->getBackup($filename);
        if (! $backup) {
            $this->error("✗ Backup file not found: {$filename}");

            return self::FAILURE;
        }

        // Show backup info
        $size = filesize($backup);
        $this->info("Backup: {$filename}");
        $this->info('Size: '.$this->formatSize($size));
        $this->info('Created: '.date('Y-m-d H:i:s', filemtime($backup)));

        // Confirmation
        if (! $this->option('force')) {
            $this->warn('⚠ WARNING: This will REPLACE all current data with the backup data!');
            if (! $this->confirm('Are you sure you want to restore from this backup?')) {
                $this->info('Restore cancelled.');

                return self::SUCCESS;
            }
        }

        $this->info('Restoring from backup...');

        try {
            $success = $backupService->restoreBackup($filename);

            if ($success) {
                $this->info('✓ Database restored successfully!');

                return self::SUCCESS;
            }

            $this->error('✗ Restore failed.');

            return self::FAILURE;
        } catch (\Exception $e) {
            $this->error('✗ Restore error: '.$e->getMessage());

            return self::FAILURE;
        }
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
