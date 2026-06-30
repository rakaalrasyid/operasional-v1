<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $employeeId = $request->query('employee_id');
        $status = $request->query('status');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $totalAttendances = Attendance::count();

        $todayAttendances = Attendance::whereDate('attendance_date', now()->toDateString())
            ->count();

        $todayCheckIn = Attendance::whereDate('attendance_date', now()->toDateString())
            ->whereNotNull('check_in_time')
            ->count();

        $todayCheckOut = Attendance::whereDate('attendance_date', now()->toDateString())
            ->whereNotNull('check_out_time')
            ->count();

        $attendances = Attendance::with('employee')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->when($status, function ($query) use ($status) {
                if ($status === 'masuk') {
                    $query->whereNotNull('check_in_time')
                        ->whereNull('check_out_time');
                }

                if ($status === 'pulang') {
                    $query->whereNotNull('check_out_time');
                }

                if ($status === 'lengkap') {
                    $query->whereNotNull('check_in_time')
                        ->whereNotNull('check_out_time');
                }

                if ($status === 'belum_lengkap') {
                    $query->whereNotNull('check_in_time')
                        ->whereNull('check_out_time');
                }
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('attendance_date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('attendance_date', '<=', $dateTo);
            })
            ->latest('attendance_date')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->where(function ($query) {
                $query->where('account_status', User::STATUS_APPROVED)
                    ->orWhereNull('account_status');
            })
            ->orderBy('name')
            ->get();

        return view('manager.attendances.index', compact(
            'attendances',
            'employees',
            'totalAttendances',
            'todayAttendances',
            'todayCheckIn',
            'todayCheckOut',
            'search',
            'employeeId',
            'status',
            'dateFrom',
            'dateTo'
        ));
    }

    public function photo(Attendance $attendance, string $type)
    {
        $photoPath = null;

        if ($type === 'masuk' || $type === 'check_in' || $type === 'in') {
            $photoPath = $attendance->check_in_selfie;
        }

        if ($type === 'pulang' || $type === 'check_out' || $type === 'out') {
            $photoPath = $attendance->check_out_selfie;
        }

        if (!$photoPath || !Storage::disk('public')->exists($photoPath)) {
            abort(404, 'Foto absensi tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($photoPath));
    }
}