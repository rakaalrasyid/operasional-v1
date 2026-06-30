<?php

namespace App\Http\Controllers\Admin;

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

        $totalUsers = User::count();

        $totalAdmins = User::where('role', User::ROLE_ADMIN)
            ->count();

        $totalManagers = User::where('role', User::ROLE_MANAGER)
            ->count();

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->count();

        $pendingAccounts = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_PENDING)
            ->count();

        $approvedAccounts = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_APPROVED)
            ->count();

        $rejectedAccounts = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_REJECTED)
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

        $userChartLabels = [
            'Admin',
            'Manager',
            'Karyawan',
        ];

        $userChartData = [
            $totalAdmins,
            $totalManagers,
            $totalEmployees,
        ];

        $accountChartLabels = [
            'Pending',
            'Approved',
            'Rejected',
        ];

        $accountChartData = [
            $pendingAccounts,
            $approvedAccounts,
            $rejectedAccounts,
        ];

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalManagers',
            'totalEmployees',
            'pendingAccounts',
            'approvedAccounts',
            'rejectedAccounts',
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
            'weeklyReportData',
            'weeklyAttendanceData',
            'taskChartLabels',
            'taskChartData',
            'userChartLabels',
            'userChartData',
            'accountChartLabels',
            'accountChartData'
        ));
    }
}