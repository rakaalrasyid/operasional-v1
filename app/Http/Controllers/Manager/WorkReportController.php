<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\WorkReport;
use App\Models\WorkReportPhoto;
use Illuminate\Support\Facades\Storage;

class WorkReportController extends Controller
{
    public function index()
    {
        $reports = WorkReport::with(['employee', 'photos'])
            ->latest()
            ->get();

        return view('manager.reports.index', compact('reports'));
    }

    public function photo(WorkReport $report)
    {
        $photo = $report->photos()->oldest()->value('photo') ?: $report->photo;

        return $this->showPhoto($photo);
    }

    public function photoDownload(WorkReport $report)
    {
        $photo = $report->photos()->oldest()->value('photo') ?: $report->photo;

        return $this->downloadPhoto($photo);
    }

    public function photoItem(WorkReportPhoto $photo)
    {
        return $this->showPhoto($photo->photo);
    }

    public function photoItemDownload(WorkReportPhoto $photo)
    {
        return $this->downloadPhoto($photo->photo);
    }

    public function destroy(WorkReport $report)
    {
        $report->load('photos');

        foreach ($report->photos as $photo) {
            $this->deletePhoto($photo->photo);
        }

        if ($report->photo) {
            $this->deletePhoto($report->photo);
        }

        $report->photos()->delete();
        $report->delete();

        return redirect()
            ->route('manager.reports.index')
            ->with('success', 'Report karyawan berhasil dihapus.');
    }

    private function showPhoto(?string $photo)
    {
        if (! $photo) {
            abort(404, 'Foto tidak ditemukan.');
        }

        if (Storage::disk('supabase')->exists($photo)) {
            $file = Storage::disk('supabase')->get($photo);
            $mime = Storage::disk('supabase')->mimeType($photo) ?: 'application/octet-stream';

            return response($file, 200)->header('Content-Type', $mime);
        }

        $localPath = storage_path('app/public/' . $photo);

        if (file_exists($localPath)) {
            return response()->file($localPath);
        }

        abort(404, 'Foto tidak ditemukan.');
    }

    private function downloadPhoto(?string $photo)
    {
        if (! $photo) {
            abort(404, 'Foto tidak ditemukan.');
        }

        if (Storage::disk('supabase')->exists($photo)) {
            $file = Storage::disk('supabase')->get($photo);
            $mime = Storage::disk('supabase')->mimeType($photo) ?: 'application/octet-stream';
            $filename = basename($photo);

            return response($file, 200)
                ->header('Content-Type', $mime)
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }

        $localPath = storage_path('app/public/' . $photo);

        if (file_exists($localPath)) {
            return response()->download($localPath, basename($photo));
        }

        abort(404, 'Foto tidak ditemukan.');
    }

    private function deletePhoto(?string $photo): void
    {
        if (! $photo) {
            return;
        }

        if (Storage::disk('supabase')->exists($photo)) {
            Storage::disk('supabase')->delete($photo);
        }

        if (Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }
    }
}
