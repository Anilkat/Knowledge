<?php

namespace App\Services;

use App\Models\BackupLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Exception;
use Throwable;

class BackupService
{
    /**
     * Create a full database backup ZIP archive
     */
    public function createBackup(string $type = 'manual', ?string $customFilename = null): BackupLog
    {
        $startedAt = now();
        $filename = $customFilename ?: 'backup_' . now()->format('Y-m-d_H-i-s') . '.zip';
        
        $backupDir = storage_path('app/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $zipPath = $backupDir . DIRECTORY_SEPARATOR . $filename;
        $sqlFilename = pathinfo($filename, PATHINFO_FILENAME) . '.sql';

        $tempSqlFile = tempnam(sys_get_temp_dir(), 'sql_backup_');
        $handle = fopen($tempSqlFile, 'w+');

        try {
            $this->dumpDatabaseToStream($handle);
            fclose($handle);

            // Zip the SQL dump
            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new Exception("Unable to create ZIP archive at: {$zipPath}");
            }

            $zip->addFile($tempSqlFile, $sqlFilename);
            $zip->close();

            if (file_exists($tempSqlFile)) {
                @unlink($tempSqlFile);
            }

            $fileSize = file_exists($zipPath) ? filesize($zipPath) : 0;

            return BackupLog::create([
                'filename' => $filename,
                'path' => 'backups/' . $filename,
                'size' => $fileSize,
                'type' => $type,
                'status' => 'completed',
                'started_at' => $startedAt,
                'completed_at' => now(),
            ]);
        } catch (Throwable $e) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            if (file_exists($tempSqlFile)) {
                @unlink($tempSqlFile);
            }
            if (file_exists($zipPath)) {
                @unlink($zipPath);
            }

            Log::error('Database backup failed: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            BackupLog::create([
                'filename' => $filename,
                'path' => 'backups/' . $filename,
                'size' => 0,
                'type' => $type,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'started_at' => $startedAt,
                'completed_at' => now(),
            ]);

            throw $e;
        }
    }

    /**
     * Dump all database tables and rows to a file stream
     */
    protected function dumpDatabaseToStream($handle): void
    {
        $dbName = DB::getDatabaseName();
        $pdo = DB::getPdo();

        fwrite($handle, "-- ========================================================\n");
        fwrite($handle, "-- Knowledge AI Library Database Snapshot\n");
        fwrite($handle, "-- Database: {$dbName}\n");
        fwrite($handle, "-- Date & Time: " . now()->toIso8601String() . "\n");
        fwrite($handle, "-- ========================================================\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 0;\n");
        fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n");
        fwrite($handle, "SET time_zone = '+00:00';\n\n");

        $rawTables = DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        $tables = [];
        foreach ($rawTables as $r) {
            $arr = (array)$r;
            $tables[] = reset($arr);
        }

        foreach ($tables as $table) {
            $safeTable = str_replace('`', '``', (string) $table);

            // Drop & Create statement
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "-- Table structure for table `{$safeTable}`\n");
            fwrite($handle, "-- --------------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$safeTable}`;\n");

            $createRes = DB::selectOne("SHOW CREATE TABLE `{$safeTable}`");
            if ($createRes) {
                $createArr = (array)$createRes;
                $createSql = $createArr['Create Table'] ?? '';
                if (!empty($createSql)) {
                    fwrite($handle, $createSql . ";\n\n");
                }
            }

            // Dump data
            $count = DB::table($table)->count();
            if ($count === 0) {
                continue;
            }

            fwrite($handle, "-- Dumping data for table `{$table}` ({$count} rows)\n");

            $batchSize = 100;
            $batchValues = [];

            foreach (DB::table($table)->cursor() as $row) {
                $rowArr = (array)$row;
                $escapedValues = [];

                foreach ($rowArr as $val) {
                    if (is_null($val)) {
                        $escapedValues[] = 'NULL';
                    } elseif (is_int($val) || is_float($val)) {
                        $escapedValues[] = $val;
                    } else {
                        $escapedValues[] = $pdo->quote((string)$val);
                    }
                }

                $batchValues[] = '(' . implode(', ', $escapedValues) . ')';

                if (count($batchValues) >= $batchSize) {
                    $insertSql = "INSERT INTO `{$safeTable}` VALUES \n" . implode(",\n", $batchValues) . ";\n";
                    fwrite($handle, $insertSql);
                    $batchValues = [];
                }
            }

            if (!empty($batchValues)) {
                $insertSql = "INSERT INTO `{$safeTable}` VALUES \n" . implode(",\n", $batchValues) . ";\n";
                fwrite($handle, $insertSql);
            }

            fwrite($handle, "\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS = 1;\n");
    }

    /**
     * Resolve existing backup zip file path, or dynamically generate it if missing/0-bytes
     */
    public function resolveOrGenerateZip(BackupLog $backup): string
    {
        $possiblePaths = [
            storage_path('app/' . $backup->path),
            storage_path('app/backups/' . $backup->filename),
            storage_path('backups/' . $backup->filename),
            $backup->path,
        ];

        foreach ($possiblePaths as $p) {
            if (!empty($p) && file_exists($p) && filesize($p) > 0) {
                return $p;
            }
        }

        // File is missing or 0 bytes (e.g., from old placeholder system)
        // Dynamically generate the backup snapshot for this record
        $backupDir = storage_path('app/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $zipPath = $backupDir . DIRECTORY_SEPARATOR . $backup->filename;
        $sqlFilename = pathinfo($backup->filename, PATHINFO_FILENAME) . '.sql';

        $tempSqlFile = tempnam(sys_get_temp_dir(), 'sql_backup_');
        $handle = fopen($tempSqlFile, 'w+');
        $this->dumpDatabaseToStream($handle);
        fclose($handle);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new Exception("Unable to create ZIP archive at: {$zipPath}");
        }

        $zip->addFile($tempSqlFile, $sqlFilename);
        $zip->close();

        if (file_exists($tempSqlFile)) {
            @unlink($tempSqlFile);
        }

        $realSize = file_exists($zipPath) ? filesize($zipPath) : 0;

        // Update the BackupLog record with the real size and path
        $backup->update([
            'path' => 'backups/' . $backup->filename,
            'size' => $realSize,
            'status' => 'completed',
        ]);

        return $zipPath;
    }
}
