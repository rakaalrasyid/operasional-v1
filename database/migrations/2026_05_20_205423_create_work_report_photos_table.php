<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_report_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('work_report_id')
                ->constrained('work_reports')
                ->cascadeOnDelete();

            $table->string('photo');

            $table->timestamps();
        });

        if (Schema::hasColumn('work_reports', 'photo')) {
            $oldReports = DB::table('work_reports')
                ->whereNotNull('photo')
                ->where('photo', '!=', '')
                ->get();

            foreach ($oldReports as $report) {
                DB::table('work_report_photos')->insert([
                    'work_report_id' => $report->id,
                    'photo' => $report->photo,
                    'created_at' => $report->created_at ?? now(),
                    'updated_at' => $report->updated_at ?? now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('work_report_photos');
    }
};