<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportSqliteData extends Command
{
    protected $signature = 'sqlite:import-old {--fresh : Kosongkan data Supabase dulu sebelum import}';

    protected $description = 'Import data lama dari database SQLite lokal ke database online yang sedang aktif di .env';

    public function handle(): int
    {
        $sqlitePath = database_path('database.sqlite');

        if (! file_exists($sqlitePath)) {
            $this->error('File SQLite tidak ditemukan: ' . $sqlitePath);
            return self::FAILURE;
        }

        Config::set('database.connections.sqlite_old', [
            'driver' => 'sqlite',
            'database' => $sqlitePath,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        DB::purge('sqlite_old');

        $tables = [
            'users',
            'office_locations',
            'tasks',
            'work_reports',
            'work_report_photos',
            'attendances',
        ];

        if ($this->option('fresh')) {
            if (! $this->confirm('Semua data lama di database online akan dikosongkan dulu. Lanjutkan?', true)) {
                $this->warn('Import dibatalkan.');
                return self::SUCCESS;
            }

            $this->truncateOnlineTables(array_reverse($tables));
        }

        foreach ($tables as $table) {
            $this->importTable($table);
        }

        $this->resetPostgresSequences($tables);

        $this->info('Import SQLite ke database online selesai.');

        return self::SUCCESS;
    }

    private function truncateOnlineTables(array $tables): void
    {
        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::statement('TRUNCATE TABLE "' . $table . '" RESTART IDENTITY CASCADE');
            $this->line('Data online dikosongkan: ' . $table);
        }
    }

    private function importTable(string $table): void
    {
        if (! Schema::connection('sqlite_old')->hasTable($table)) {
            $this->warn('Tabel SQLite tidak ada, dilewati: ' . $table);
            return;
        }

        if (! Schema::hasTable($table)) {
            $this->warn('Tabel online tidak ada, dilewati: ' . $table);
            return;
        }

        $rows = DB::connection('sqlite_old')->table($table)->orderBy('id')->get();

        if ($rows->isEmpty()) {
            $this->line('Tidak ada data: ' . $table);
            return;
        }

        $targetColumns = Schema::getColumnListing($table);
        $insertRows = [];

        foreach ($rows as $row) {
            $data = (array) $row;

            $filtered = array_intersect_key($data, array_flip($targetColumns));

            $insertRows[] = $filtered;
        }

        foreach (array_chunk($insertRows, 200) as $chunk) {
            DB::table($table)->insert($chunk);
        }

        $this->info('Berhasil import ' . count($insertRows) . ' data ke tabel: ' . $table);
    }

    private function resetPostgresSequences(array $tables): void
    {
        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            if (! in_array('id', Schema::getColumnListing($table), true)) {
                continue;
            }

            DB::statement("SELECT setval(pg_get_serial_sequence('{$table}', 'id'), COALESCE((SELECT MAX(id) FROM \"{$table}\"), 1), (SELECT COUNT(*) FROM \"{$table}\") > 0)");
        }
    }
}
