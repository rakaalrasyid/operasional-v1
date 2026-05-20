<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use App\Models\WorkReport;
use App\Models\WorkReportPhoto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class UploadLocalFilesToSupabase extends Command
{
    protected $signature = 'storage:upload-local-to-supabase';

    protected $description = 'Upload file lama dari storage lokal ke Supabase Storage dengan path yang sama';

    public function handle(): int
    {
        $this->info('Mulai upload file lama ke Supabase Storage...');

        $paths = collect();

        $paths = $paths->merge(
            WorkReport::query()
                ->whereNotNull('photo')
                ->pluck('photo')
        );

        $paths = $paths->merge(
            WorkReportPhoto::query()
                ->whereNotNull('photo')
                ->pluck('photo')
        );

        $paths = $paths->merge(
            Attendance::query()
                ->whereNotNull('check_in_selfie')
                ->pluck('check_in_selfie')
        );

        $paths = $paths->merge(
            Attendance::query()
                ->whereNotNull('check_out_selfie')
                ->pluck('check_out_selfie')
        );

        $paths = $paths
            ->filter()
            ->unique()
            ->values();

        if ($paths->isEmpty()) {
            $this->warn('Tidak ada path file di database.');
            return self::SUCCESS;
        }

        $uploaded = 0;
        $skipped = 0;
        $missing = 0;
        $failed = 0;

        $bar = $this->output->createProgressBar($paths->count());
        $bar->start();

        foreach ($paths as $path) {
            try {
                if (Storage::disk('supabase')->exists($path)) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                if (! Storage::disk('public')->exists($path)) {
                    $missing++;
                    $bar->advance();
                    continue;
                }

                $contents = Storage::disk('public')->get($path);

                Storage::disk('supabase')->put($path, $contents);

                $uploaded++;
            } catch (\Throwable $e) {
                $failed++;
                $this->newLine();
                $this->error('Gagal upload: ' . $path);
                $this->error($e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info('Selesai.');
        $this->line('Berhasil upload : ' . $uploaded);
        $this->line('Sudah ada       : ' . $skipped);
        $this->line('File tidak ada  : ' . $missing);
        $this->line('Gagal upload    : ' . $failed);

        return self::SUCCESS;
    }
}
