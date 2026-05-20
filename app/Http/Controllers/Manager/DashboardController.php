<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkReport;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = User::where('role', 'karyawan')->count();

        $totalTasks = Task::count();

        $totalReports = WorkReport::count();

        $totalAttendancesToday = Attendance::whereDate('attendance_date', now()->toDateString())->count();

        $latestReports = WorkReport::with('employee')
            ->latest()
            ->take(5)
            ->get();

        $latestAttendances = Attendance::with('employee')
            ->latest()
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'totalEmployees',
            'totalTasks',
            'totalReports',
            'totalAttendancesToday',
            'latestReports',
            'latestAttendances'
        ));
    }
}