<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class VerifyBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:verify {filename? : Verify a specific backup file, or all backups if omitted}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify backup integrity and validity';

    /**
     * Execute the console command.
     */
    public function handle(BackupService $backupService): int
    {
        $filename = $this->argument('filename');

        if ($filename) {
            return $this->verifyBackup($backupService, $filename);
        }

        // Verify all backups
        $backups = $backupService->getBackups();

        if (empty($backups)) {
            $this->warn('No backups found to verify.');

            return self::SUCCESS;
        }

        $this->info('Verifying '.count($backups).' backup(s)...');
        $this->newLine();

        $successCount = 0;
        $failCount = 0;

        foreach ($backups as $backup) {
            if ($this->verifyBackup($backupService, $backup['filename'], false)) {
                $successCount++;
            } else {
                $failCount++;
            }
        }

        $this->newLine();
        $this->info("Results: {$successCount} passed, {$failCount} failed");

        return $failCount > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Verify a single backup file.
     */
    protected function verifyBackup(BackupService $backupService, string $filename, bool $showOutput = true): bool
    {
        $filepath = $backupService->getBackup($filename);

        if (! $filepath) {
            if ($showOutput) {
                $this->error("✗ Backup not found: {$filename}");
            }

            return false;
        }

        $errors = [];

        // Check file exists and is readable
        if (! file_exists($filepath)) {
            $errors[] = 'File does not exist';
        }

        if (! is_readable($filepath)) {
            $errors[] = 'File is not readable';
        }

        // Check file size
        $size = filesize($filepath);
        if ($size === 0) {
            $errors[] = 'File is empty';
        }

        // Check content
        $content = file_get_contents($filepath);
        if ($content === false) {
            $errors[] = 'Cannot read file content';
        } else {
            // Check for SQL content
            if (strpos($content, '-- Database Backup') === false) {
                $errors[] = 'Invalid backup format';
            }

            // Check for table definitions
            if (strpos($content, 'CREATE TABLE') === false && strpos($content, 'CREATE TABLE IF NOT EXISTS') === false) {
                $errors[] = 'No table definitions found';
            }

            // Check for INSERT statements (data)
            if (strpos($content, 'INSERT INTO') === false) {
                $errors[] = 'No data found in backup';
            }
        }

        if (empty($errors)) {
            if ($showOutput) {
                $this->info("✓ {$filename} (".$this->formatSize($size).')');
            }

            return true;
        }

        if ($showOutput) {
            $this->error("✗ {$filename}: ".implode(', ', $errors));
        }

        return false;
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
