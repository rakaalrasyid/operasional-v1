<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\WorkReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkReportController extends Controller
{
    public function index()
    {
        return view('employee.reports.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'photos' => 'required|array|min:1|max:100',
            'photos.*' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'description' => 'required|string',
        ], [
            'photos.required' => 'Minimal upload 1 foto.',
            'photos.array' => 'Format upload foto tidak valid.',
            'photos.min' => 'Minimal upload 1 foto.',
            'photos.max' => 'Maksimal upload 100 foto dalam satu report.',
            'photos.*.required' => 'Foto wajib diisi.',
            'photos.*.file' => 'File yang diupload harus berupa file valid.',
            'photos.*.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'description.required' => 'Deskripsi kerja wajib diisi.',
            'description.string' => 'Deskripsi kerja harus berupa teks.',
        ]);

        $storedPhotos = [];

        foreach ($request->file('photos') as $photo) {
            $storedPhotos[] = $photo->store('work-reports', 'supabase');
        }

        DB::transaction(function () use ($request, $storedPhotos) {
            $report = WorkReport::create([
                'employee_id' => auth()->id(),
                'photo' => $storedPhotos[0] ?? null,
                'description' => $request->description,
            ]);

            foreach ($storedPhotos as $photoPath) {
                $report->photos()->create([
                    'photo' => $photoPath,
                ]);
            }
        });

        return redirect()
            ->route('employee.reports.index')
            ->with('success', 'Report kerja berhasil dikirim dan foto tersimpan online.');
    }
}
