<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $employeeId = $request->query('employee_id');
        $status = $request->query('status');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $isAdmin = auth()->user()->role === User::ROLE_ADMIN;

        $taskQuery = Task::with(['manager', 'employee'])
            ->when(!$isAdmin, function ($query) {
                $query->where('manager_id', auth()->id());
            });

        $totalTasks = (clone $taskQuery)->count();

        $pendingTasks = (clone $taskQuery)
            ->where('status', 'pending')
            ->count();

        $processTasks = (clone $taskQuery)
            ->where('status', 'proses')
            ->count();

        $completedTasks = (clone $taskQuery)
            ->where('status', 'selesai')
            ->count();

        $tasks = $taskQuery
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                            $employeeQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('manager', function ($managerQuery) use ($search) {
                            $managerQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('task_date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('task_date', '<=', $dateTo);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->when(
                in_array('account_status', (new User())->getFillable()) || true,
                function ($query) {
                    $query->where(function ($subQuery) {
                        $subQuery->where('account_status', User::STATUS_APPROVED)
                            ->orWhereNull('account_status');
                    });
                }
            )
            ->orderBy('name')
            ->get();

        return view('manager.tasks.index', compact(
            'tasks',
            'employees',
            'totalTasks',
            'pendingTasks',
            'processTasks',
            'completedTasks',
            'search',
            'employeeId',
            'status',
            'dateFrom',
            'dateTo'
        ));
    }

    public function create()
    {
        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->where(function ($query) {
                $query->where('account_status', User::STATUS_APPROVED)
                    ->orWhereNull('account_status');
            })
            ->orderBy('name')
            ->get();

        return view('manager.tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'task_date' => [
                'required',
                'date',
            ],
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

    public function edit(Task $task)
    {
        $this->authorizeTaskAccess($task);

        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->where(function ($query) {
                $query->where('account_status', User::STATUS_APPROVED)
                    ->orWhereNull('account_status');
            })
            ->orderBy('name')
            ->get();

        return view('manager.tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTaskAccess($task);

        $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'task_date' => [
                'required',
                'date',
            ],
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
            'employee_id' => $request->employee_id,
            'title' => $request->title,
            'description' => $request->description,
            'task_date' => $request->task_date,
            'status' => $request->status,
        ]);

        return redirect()->route('manager.tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTaskAccess($task);

        $task->delete();

        return redirect()->route('manager.tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    private function authorizeTaskAccess(Task $task): void
    {
        if (auth()->user()->role === User::ROLE_ADMIN) {
            return;
        }

        if ((int) $task->manager_id !== (int) auth()->id()) {
            abort(403, 'Kamu tidak memiliki akses ke tugas ini.');
        }
    }
}