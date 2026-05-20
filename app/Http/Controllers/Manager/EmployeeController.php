<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Models\WorkReport;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'karyawan')
            ->latest()
            ->get();

        return view('manager.employees.index', compact('employees'));
    }

    public function destroy(User $employee)
    {
        if ($employee->role !== 'karyawan') {
            return redirect()->route('manager.employees.index')
                ->with('error', 'Akun ini bukan akun karyawan.');
        }

        $reports = WorkReport::with('photos')
            ->where('employee_id', $employee->id)
            ->get();

        foreach ($reports as $report) {
            foreach ($report->photos as $photo) {
                if ($photo->photo && Storage::disk('public')->exists($photo->photo)) {
                    Storage::disk('public')->delete($photo->photo);
                }
            }

            if ($report->photo && Storage::disk('public')->exists($report->photo)) {
                Storage::disk('public')->delete($report->photo);
            }

            $report->photos()->delete();
            $report->delete();
        }

        $attendances = Attendance::where('employee_id', $employee->id)->get();

        foreach ($attendances as $attendance) {
            if ($attendance->check_in_selfie && Storage::disk('public')->exists($attendance->check_in_selfie)) {
                Storage::disk('public')->delete($attendance->check_in_selfie);
            }

            if ($attendance->check_out_selfie && Storage::disk('public')->exists($attendance->check_out_selfie)) {
                Storage::disk('public')->delete($attendance->check_out_selfie);
            }

            $attendance->delete();
        }

        $employeeName = $employee->name;

        $employee->delete();

        return redirect()->route('manager.employees.index')
            ->with('success', 'Akun karyawan ' . $employeeName . ' berhasil dihapus.');
    }
}