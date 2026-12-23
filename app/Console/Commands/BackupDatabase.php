<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'gyanorbit:backup {--keep=14 : Number of recent backup files to retain}';

    protected $description = 'Create a pure-PHP SQL database backup inside storage/app/backups and prune old backups.';

    public function handle(): int
    {
        $dir = storage_path('app/backups');
        File::ensureDirectoryExists($dir);

        $fileName = 'gyanorbit-'.now()->format('Y-m-d-His').'.sql';
        $fullPath = $dir.DIRECTORY_SEPARATOR.$fileName;

        $handle = fopen($fullPath, 'w');
        if (! $handle) {
            $this->error("Could not open backup file: {$fullPath}");

            return self::FAILURE;
        }

        $pdo = DB::connection()->getPdo();
        $tables = DB::select('SHOW TABLES');
        $dbName = DB::connection()->getDatabaseName();
        $key = 'Tables_in_'.$dbName;

        fwrite($handle, '-- GyanOrbit Automated SQL Backup ('.now()->toDateTimeString().")\n\nSET FOREIGN_KEY_CHECKS=0;\n\n");

        foreach ($tables as $row) {
            $table = $row->$key ?? array_values((array) $row)[0];
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = ((array) $create[0])['Create Table'] ?? '';
            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n");

            foreach (DB::table($table)->cursor() as $record) {
                $arr = (array) $record;
                $values = array_map(static fn ($val) => $val === null ? 'NULL' : $pdo->quote((string) $val), $arr);
                $cols = implode('`, `', array_keys($arr));
                fwrite($handle, "INSERT INTO `{$table}` (`{$cols}`) VALUES (".implode(', ', $values).");\n");
            }

            fwrite($handle, "\n");
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);

        // Prune older backups beyond retention limit
        $keep = max(1, (int) $this->option('keep'));
        $files = collect(File::glob($dir.DIRECTORY_SEPARATOR.'gyanorbit-*.sql'))
            ->sortDesc()
            ->values();

        foreach ($files->slice($keep) as $old) {
            File::delete($old);
        }

        $sizeKb = round(filesize($fullPath) / 1024, 1);
        $this->info("Backup created: {$fileName} ({$sizeKb} KB)");

        return self::SUCCESS;
    }
}
