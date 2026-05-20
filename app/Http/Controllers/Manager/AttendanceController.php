<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')
            ->orderBy('attendance_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('manager.attendances.index', compact('attendances'));
    }

    public function photo(Attendance $attendance, string $type)
    {
        if ($type === 'masuk') {
            $photo = $attendance->check_in_selfie;
        } elseif ($type === 'pulang') {
            $photo = $attendance->check_out_selfie;
        } else {
            abort(404, 'Foto tidak ditemukan.');
        }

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
}