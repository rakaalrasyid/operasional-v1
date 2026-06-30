<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\OfficeLocation;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendance = Attendance::where('employee_id', auth()->id())
            ->whereDate('attendance_date', now()->toDateString())
            ->first();

        $attendanceHistory = Attendance::where('employee_id', auth()->id())
            ->latest()
            ->take(12)
            ->get();

        $officeLocation = OfficeLocation::first();

        return view('employee.attendances.index', compact(
            'attendance',
            'attendanceHistory',
            'officeLocation'
        ));
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'selfie' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Lokasi kantor belum diatur.');
        }

        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude
        );

        if ($distance > $officeLocation->radius) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Absen gagal. Kamu berada di luar radius lokasi kantor. Jarak kamu sekitar ' . round($distance) . ' meter.');
        }

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', auth()->id())
            ->whereDate('attendance_date', $today)
            ->first();

        if ($attendance && $attendance->check_in_time) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Kamu sudah absen masuk hari ini.');
        }

        $selfiePath = $request->file('selfie')->store('attendance-selfies', 'public');

        Attendance::updateOrCreate(
            [
                'employee_id' => auth()->id(),
                'attendance_date' => $today,
            ],
            [
                'check_in_time' => now()->format('H:i:s'),
                'check_in_latitude' => $request->latitude,
                'check_in_longitude' => $request->longitude,
                'check_in_selfie' => $selfiePath,
                'status' => 'masuk',
            ]
        );

        return redirect()->route('employee.attendances.index')
            ->with('success', 'Absen masuk berhasil. Jarak dari kantor sekitar ' . round($distance) . ' meter.');
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            'selfie' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $officeLocation = OfficeLocation::first();

        if (!$officeLocation) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Lokasi kantor belum diatur.');
        }

        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $officeLocation->latitude,
            $officeLocation->longitude
        );

        if ($distance > $officeLocation->radius) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Absen gagal. Kamu berada di luar radius lokasi kantor. Jarak kamu sekitar ' . round($distance) . ' meter.');
        }

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', auth()->id())
            ->whereDate('attendance_date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Kamu belum absen masuk hari ini.');
        }

        if ($attendance->check_out_time) {
            return redirect()->route('employee.attendances.index')
                ->with('error', 'Kamu sudah absen pulang hari ini.');
        }

        $selfiePath = $request->file('selfie')->store('attendance-selfies', 'public');

        $attendance->update([
            'check_out_time' => now()->format('H:i:s'),
            'check_out_latitude' => $request->latitude,
            'check_out_longitude' => $request->longitude,
            'check_out_selfie' => $selfiePath,
            'status' => 'pulang',
        ]);

        return redirect()->route('employee.attendances.index')
            ->with('success', 'Absen pulang berhasil. Jarak dari kantor sekitar ' . round($distance) . ' meter.');
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000;

        $lat1 = deg2rad((float) $lat1);
        $lon1 = deg2rad((float) $lon1);
        $lat2 = deg2rad((float) $lat2);
        $lon2 = deg2rad((float) $lon2);

        $latDifference = $lat2 - $lat1;
        $lonDifference = $lon2 - $lon1;

        $a = sin($latDifference / 2) * sin($latDifference / 2) +
            cos($lat1) * cos($lat2) *
            sin($lonDifference / 2) * sin($lonDifference / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}