<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $employeeId = auth()->id();

        $today = now()->toDateString();

        $todayTasks = Task::with(['manager', 'employee'])
            ->where('employee_id', $employeeId)
            ->whereDate('task_date', $today)
            ->latest()
            ->get();

        $totalTasks = Task::where('employee_id', $employeeId)
            ->count();

        $totalTodayTasks = Task::where('employee_id', $employeeId)
            ->whereDate('task_date', $today)
            ->count();

        $totalPendingTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->count();

        $totalProcessTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'proses')
            ->count();

        $totalCompletedTasks = Task::where('employee_id', $employeeId)
            ->where('status', 'selesai')
            ->count();

        $tasks = Task::with(['manager', 'employee'])
            ->where('employee_id', $employeeId)
            ->latest('task_date')
            ->latest()
            ->paginate(10);

        return view('employee.tasks.index', compact(
            'todayTasks',
            'tasks',
            'totalTasks',
            'totalTodayTasks',
            'totalPendingTasks',
            'totalProcessTasks',
            'totalCompletedTasks'
        ));
    }

    public function show(Task $task): View
    {
        $task = Task::with(['manager', 'employee'])
            ->where('employee_id', auth()->id())
            ->where('id', $task->id)
            ->firstOrFail();

        return view('employee.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        if ((int) $task->employee_id !== (int) auth()->id()) {
            abort(403, 'Kamu tidak memiliki akses untuk mengubah tugas ini.');
        }

        $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'proses',
                    'selesai',
                ]),
            ],
        ]);

        $task->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }
}