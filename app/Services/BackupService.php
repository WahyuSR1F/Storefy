<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BackupService
{
    protected string $backupPath;

    public function __construct()
    {
        $this->backupPath = config('inventory.backup.path', storage_path('app/public/backups'));
    }

    /**
     * Create a database backup.
     */
    public function createBackup(): ?string
    {
        $retries = config('inventory.backup.retry_attempts', 3);
        $attempt = 0;

        while ($attempt < $retries) {
            try {
                $filename = 'backup_'.now()->format('Ymd_His').'.sql';
                $filepath = $this->backupPath.'/'.$filename;

                // Ensure backup directory exists
                if (! File::isDirectory($this->backupPath)) {
                    File::makeDirectory($this->backupPath, 0755, true, true);
                }

                // Create SQL dump
                $sql = $this->generateSqlDump();
                File::put($filepath, $sql);

                // Verify backup was created
                if (File::exists($filepath) && File::size($filepath) > 0) {
                    Log::info("Backup created successfully: {$filename}");

                    // Clean old backups
                    $this->cleanOldBackups();

                    return $filename;
                }
            } catch (\Exception $e) {
                Log::error("Backup attempt {$attempt} failed: {$e->getMessage()}");
            }

            $attempt++;
            sleep(1); // Wait before retry
        }

        Log::error("Backup failed after {$retries} attempts");

        return null;
    }

    /**
     * Get all available backups.
     */
    public function getBackups(): array
    {
        if (! File::isDirectory($this->backupPath)) {
            return [];
        }

        $files = File::files($this->backupPath);
        $backups = [];

        foreach ($files as $file) {
            if (str_ends_with($file->getFilename(), '.sql')) {
                $backups[] = [
                    'filename' => $file->getFilename(),
                    'path' => $file->getPathname(),
                    'size' => $file->getSize(),
                    'created_at' => $file->getMTime(),
                ];
            }
        }

        // Sort by creation date (newest first)
        usort($backups, fn ($a, $b) => $b['created_at'] <=> $a['created_at']);

        return $backups;
    }

    /**
     * Get a specific backup file.
     */
    public function getBackup(string $filename): ?string
    {
        $filepath = $this->backupPath.'/'.$filename;

        if (File::exists($filepath)) {
            return $filepath;
        }

        return null;
    }

    /**
     * Restore from a backup file.
     */
    public function restoreBackup(string $filename): bool
    {
        $filepath = $this->getBackup($filename);

        if (! $filepath) {
            return false;
        }

        try {
            $sql = File::get($filepath);

            // Execute SQL statements
            $statements = array_filter(
                array_map('trim', explode(';', $sql)),
                fn ($statement) => ! empty($statement)
            );

            DB::beginTransaction();

            foreach ($statements as $statement) {
                DB::unprepared($statement);
            }

            DB::commit();

            Log::info("Backup restored successfully: {$filename}");

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Backup restore failed: {$e->getMessage()}");

            return false;
        }
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup(string $filename): bool
    {
        $filepath = $this->getBackup($filename);

        if ($filepath) {
            File::delete($filepath);

            return true;
        }

        return false;
    }

    /**
     * Clean old backups based on retention policy.
     */
    protected function cleanOldBackups(): void
    {
        $retentionDays = config('inventory.backup.retention_days', 7);
        $cutoffTime = now()->subDays($retentionDays)->timestamp;

        $backups = $this->getBackups();

        foreach ($backups as $backup) {
            if ($backup['created_at'] < $cutoffTime) {
                $this->deleteBackup($backup['filename']);
                Log::info("Old backup deleted: {$backup['filename']}");
            }
        }
    }

    /**
     * Generate SQL dump of the database.
     */
    protected function generateSqlDump(): string
    {
        $tables = $this->getTables();
        $sql = "-- Database Backup\n";
        $sql .= '-- Created at: '.now()->toDateTimeString()."\n\n";

        foreach ($tables as $table) {
            $sql .= $this->getTableSql($table)."\n\n";
        }

        return $sql;
    }

    /**
     * Get all table names from the database.
     */
    protected function getTables(): array
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");

            return array_column($tables, 'name');
        }

        if ($driver === 'mysql') {
            $tables = DB::select('SHOW TABLES');
            $tableNames = [];
            foreach ($tables as $table) {
                $tableNames[] = reset($table);
            }

            return $tableNames;
        }

        return [];
    }

    /**
     * Get SQL dump for a specific table.
     */
    protected function getTableSql(string $table): string
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            $createTable = DB::select("SELECT sql FROM sqlite_master WHERE name = '{$table}'");
            $sql = $createTable[0]->sql ?? '';

            $rows = DB::select("SELECT * FROM {$table}");
            foreach ($rows as $row) {
                $columns = array_keys((array) $row);
                $values = array_map(function ($value) {
                    if ($value === null) {
                        return 'NULL';
                    }
                    if (is_numeric($value)) {
                        return $value;
                    }

                    return "'".addslashes($value)."'";
                }, (array) $row);

                $sql .= ";\nINSERT INTO {$table} (".implode(', ', $columns).') VALUES ('.implode(', ', $values).')';
            }

            return $sql.';';
        }

        if ($driver === 'mysql') {
            // Use mysqldump for MySQL (simplified)
            return "-- Table: {$table}\n-- (MySQL dump requires mysqldump command)\n";
        }

        return '';
    }
}
