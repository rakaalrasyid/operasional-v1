<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('account_status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->count();

        $activeEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_APPROVED)
            ->count();

        $pendingEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_PENDING)
            ->count();

        $rejectedEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_REJECTED)
            ->count();

        return view('manager.employees.index', compact(
            'employees',
            'totalEmployees',
            'activeEmployees',
            'pendingEmployees',
            'rejectedEmployees',
            'search',
            'status'
        ));
    }
}