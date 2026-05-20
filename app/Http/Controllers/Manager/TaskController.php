<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['manager', 'employee'])
            ->latest()
            ->get();

        return view('manager.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $employees = User::where('role', 'karyawan')->get();

        return view('manager.tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'task_date' => 'required|date',
        ]);

        Task::create([
            'manager_id' => auth()->id(),
            'employee_id' => $request->employee_id,
            'title' => $request->title,
            'description' => $request->description,
            'task_date' => $request->task_date,
            'status' => 'pending',
        ]);

        return redirect()->route('manager.tasks.index')
            ->with('success', 'Tugas berhasil dibuat.');
    }
}