<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\WorkReport;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $todayTasks = Task::where('employee_id', auth()->id())
            ->whereDate('task_date', $today)
            ->latest()
            ->get();

        $attendanceToday = Attendance::where('employee_id', auth()->id())
            ->whereDate('attendance_date', $today)
            ->first();

        $totalReports = WorkReport::where('employee_id', auth()->id())
            ->count();

        $latestReports = WorkReport::where('employee_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('employee.dashboard', compact(
            'todayTasks',
            'attendanceToday',
            'totalReports',
            'latestReports'
        ));
    }
}