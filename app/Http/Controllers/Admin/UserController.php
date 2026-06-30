<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('account_status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();

        $totalAdmins = User::where('role', User::ROLE_ADMIN)
            ->count();

        $totalManagers = User::where('role', User::ROLE_MANAGER)
            ->count();

        $totalEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->count();

        $pendingEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->where('account_status', User::STATUS_PENDING)
            ->count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers',
            'totalAdmins',
            'totalManagers',
            'totalEmployees',
            'pendingEmployees',
            'search',
            'role',
            'status'
        ));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'role' => [
                'required',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_MANAGER,
                    User::ROLE_EMPLOYEE,
                ]),
            ],
            'account_status' => [
                'nullable',
                Rule::in([
                    User::STATUS_PENDING,
                    User::STATUS_APPROVED,
                    User::STATUS_REJECTED,
                ]),
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $accountStatus = $this->normalizeAccountStatus(
            $request->role,
            $request->account_status
        );

        $approvalData = $this->buildApprovalData($accountStatus);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'account_status' => $accountStatus,
            'approved_at' => $approvalData['approved_at'],
            'approved_by' => $approvalData['approved_by'],
            'password' => $request->password,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => [
                'required',
                Rule::in([
                    User::ROLE_ADMIN,
                    User::ROLE_MANAGER,
                    User::ROLE_EMPLOYEE,
                ]),
            ],
            'account_status' => [
                'nullable',
                Rule::in([
                    User::STATUS_PENDING,
                    User::STATUS_APPROVED,
                    User::STATUS_REJECTED,
                ]),
            ],
            'password' => [
                'nullable',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        if ($user->id === auth()->id() && $request->role !== User::ROLE_ADMIN) {
            return redirect()->route('admin.users.edit', $user)
                ->with('error', 'Kamu tidak bisa mengubah role akun admin yang sedang digunakan.');
        }

        $accountStatus = $this->normalizeAccountStatus(
            $request->role,
            $request->account_status
        );

        $approvalData = $this->buildApprovalData($accountStatus);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'account_status' => $accountStatus,
            'approved_at' => $approvalData['approved_at'],
            'approved_by' => $approvalData['approved_by'],
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Kamu tidak bisa menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    private function normalizeAccountStatus(string $role, ?string $accountStatus): string
    {
        if ($role !== User::ROLE_EMPLOYEE) {
            return User::STATUS_APPROVED;
        }

        return $accountStatus ?: User::STATUS_APPROVED;
    }

    private function buildApprovalData(string $accountStatus): array
    {
        if ($accountStatus === User::STATUS_APPROVED) {
            return [
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ];
        }

        if ($accountStatus === User::STATUS_REJECTED) {
            return [
                'approved_at' => null,
                'approved_by' => auth()->id(),
            ];
        }

        return [
            'approved_at' => null,
            'approved_by' => null,
        ];
    }
}