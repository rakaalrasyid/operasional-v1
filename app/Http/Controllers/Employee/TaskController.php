<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('employee_id', auth()->id())
            ->whereDate('task_date', now()->toDateString())
            ->latest()
            ->get();

        return view('employee.tasks.index', compact('tasks'));
    }
}