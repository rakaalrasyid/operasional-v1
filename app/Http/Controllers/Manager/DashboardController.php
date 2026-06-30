<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkReport;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startDate = Carbon::today()->subDays(6);

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->count();

        $totalTasks = Task::count();

        $pendingTasks = Task::where('status', 'pending')
            ->count();

        $processTasks = Task::where('status', 'proses')
            ->count();

        $completedTasks = Task::where('status', 'selesai')
            ->count();

        $totalReports = WorkReport::count();

        $todayReports = WorkReport::whereDate('created_at', $today->toDateString())
            ->count();

        $totalAttendances = Attendance::count();

        $todayAttendances = Attendance::whereDate('attendance_date', $today->toDateString())
            ->count();

        $todayCheckIns = Attendance::whereDate('attendance_date', $today->toDateString())
            ->whereNotNull('check_in_time')
            ->count();

        $todayCheckOuts = Attendance::whereDate('attendance_date', $today->toDateString())
            ->whereNotNull('check_out_time')
            ->count();

        $lastSevenDays = collect(range(6, 0))->map(function ($day) {
            return Carbon::today()->subDays($day);
        });

        $weeklyLabels = $lastSevenDays->map(function ($date) {
            return $date->format('d/m');
        })->values();

        $weeklyTaskCounts = Task::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereDate('created_at', '>=', $startDate->toDateString())
            ->groupBy('date')
            ->pluck('total', 'date');

        $weeklyTaskData = $lastSevenDays->map(function ($date) use ($weeklyTaskCounts) {
            return (int) ($weeklyTaskCounts[$date->toDateString()] ?? 0);
        })->values();

        $weeklyReportCounts = WorkReport::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereDate('created_at', '>=', $startDate->toDateString())
            ->groupBy('date')
            ->pluck('total', 'date');

        $weeklyReportData = $lastSevenDays->map(function ($date) use ($weeklyReportCounts) {
            return (int) ($weeklyReportCounts[$date->toDateString()] ?? 0);
        })->values();

        $weeklyAttendanceCounts = Attendance::selectRaw('attendance_date as date, COUNT(*) as total')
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
            $todayCheckIns,
            $todayCheckOuts,
        ];

        return view('manager.dashboard', compact(
            'totalEmployees',
            'totalTasks',
            'pendingTasks',
            'processTasks',
            'completedTasks',
            'totalReports',
            'todayReports',
            'totalAttendances',
            'todayAttendances',
            'todayCheckIns',
            'todayCheckOuts',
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