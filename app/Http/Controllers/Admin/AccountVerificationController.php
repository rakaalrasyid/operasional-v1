<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status', User::STATUS_PENDING);

        $users = User::where('role', User::ROLE_EMPLOYEE)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('account_status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->count();

        $pendingUsers = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_PENDING)
            ->count();

        $approvedUsers = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_APPROVED)
            ->count();

        $rejectedUsers = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_REJECTED)
            ->count();

        return view('admin.account-verifications.index', compact(
            'users',
            'totalEmployees',
            'pendingUsers',
            'approvedUsers',
            'rejectedUsers',
            'search',
            'status'
        ));
    }

    public function approve(User $user): RedirectResponse
    {
        if (!$user->isEmployee()) {
            return redirect()->route('admin.account-verifications.index')
                ->with('error', 'Hanya akun karyawan yang bisa diverifikasi.');
        }

        $user->update([
            'account_status' => User::STATUS_APPROVED,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('admin.account-verifications.index')
            ->with('success', 'Akun karyawan berhasil disetujui.');
    }

    public function reject(User $user): RedirectResponse
    {
        if (!$user->isEmployee()) {
            return redirect()->route('admin.account-verifications.index')
                ->with('error', 'Hanya akun karyawan yang bisa ditolak.');
        }

        $user->update([
            'account_status' => User::STATUS_REJECTED,
            'approved_at' => null,
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('admin.account-verifications.index')
            ->with('success', 'Akun karyawan berhasil ditolak.');
    }
}