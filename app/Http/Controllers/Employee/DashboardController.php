<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\WorkReport;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $employeeId = auth()->id();

        $today = Carbon::today();
        $startDate = Carbon::today()->subDays(6);

        $totalTasks = Task::where('employee_id', $employeeId)
            ->count();

        $todayTasks = Task::where('employee_id', $employeeId)
            ->whereDate('task_date', $today->toDateString())
            ->count();

        $pendingTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->count();

        $processTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'proses')
            ->count();

        $completedTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'selesai')
            ->count();

        $totalReports = WorkReport::where('employee_id', $employeeId)
            ->count();

        $todayReports = WorkReport::where('employee_id', $employeeId)
            ->whereDate('created_at', $today->toDateString())
            ->count();

        $totalAttendances = Attendance::where('employee_id', $employeeId)
            ->count();

        $attendanceToday = Attendance::where('employee_id', $employeeId)
            ->whereDate('attendance_date', $today->toDateString())
            ->first();

        $hasCheckInToday = $attendanceToday && $attendanceToday->check_in_time ? 1 : 0;

        $hasCheckOutToday = $attendanceToday && $attendanceToday->check_out_time ? 1 : 0;

        $attendanceStatus = 'Belum Absen';

        if ($attendanceToday && $attendanceToday->check_in_time && !$attendanceToday->check_out_time) {
            $attendanceStatus = 'Sudah Masuk';
        }

        if ($attendanceToday && $attendanceToday->check_in_time && $attendanceToday->check_out_time) {
            $attendanceStatus = 'Sudah Pulang';
        }

        $lastSevenDays = collect(range(6, 0))->map(function ($day) {
            return Carbon::today()->subDays($day);
        });

        $weeklyLabels = $lastSevenDays->map(function ($date) {
            return $date->format('d/m');
        })->values();

        $weeklyTaskCounts = Task::selectRaw('task_date as date, COUNT(*) as total')
            ->where('employee_id', $employeeId)
            ->whereBetween('task_date', [
                $startDate->toDateString(),
                $today->toDateString(),
            ])
            ->groupBy('task_date')
            ->pluck('total', 'date');

        $weeklyTaskData = $lastSevenDays->map(function ($date) use ($weeklyTaskCounts) {
            return (int) ($weeklyTaskCounts[$date->toDateString()] ?? 0);
        })->values();

        $weeklyReportCounts = WorkReport::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('employee_id', $employeeId)
            ->whereDate('created_at', '>=', $startDate->toDateString())
            ->groupBy('date')
            ->pluck('total', 'date');

        $weeklyReportData = $lastSevenDays->map(function ($date) use ($weeklyReportCounts) {
            return (int) ($weeklyReportCounts[$date->toDateString()] ?? 0);
        })->values();

        $weeklyAttendanceCounts = Attendance::selectRaw('attendance_date as date, COUNT(*) as total')
            ->where('employee_id', $employeeId)
            ->whereBetween('attendance_date', [
                $startDate->toDateString(),
                $today->toDateString(),
            ])
            ->groupBy('attendance_date')
            ->pluck('total', 'date');

        $weeklyAttendanceData = $lastSevenDays->map(function ($date) use ($weeklyAttendanceCounts) {
            return (int) ($weeklyAttendanceCounts[$date->toDateString()] ?? 0);
        })->values();

        $taskChartLabels = [
            'Pending',
            'Proses',
            'Selesai',
        ];

        $taskChartData = [
            $pendingTasks,
            $processTasks,
            $completedTasks,
        ];

        $attendanceChartLabels = [
            'Masuk',
            'Pulang',
        ];

        $attendanceChartData = [
            $hasCheckInToday,
            $hasCheckOutToday,
        ];

        return view('employee.dashboard', compact(
            'totalTasks',
            'todayTasks',
            'pendingTasks',
            'processTasks',
            'completedTasks',
            'totalReports',
            'todayReports',
            'totalAttendances',
            'attendanceToday',
            'attendanceStatus',
            'hasCheckInToday',
            'hasCheckOutToday',
            'weeklyLabels',
            'weeklyTaskData',
            'weeklyReportData',
            'weeklyAttendanceData',
            'taskChartLabels',
            'taskChartData',
            'attendanceChartLabels',
            'attendanceChartData'
        ));
    }
}