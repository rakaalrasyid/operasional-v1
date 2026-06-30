<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkReport;
use App\Models\WorkReportPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkReportController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $employeeId = $request->query('employee_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $totalReports = WorkReport::count();

        $todayReports = WorkReport::whereDate('created_at', now()->toDateString())
            ->count();

        $totalPhotos = WorkReportPhoto::count();

        $totalEmployeesWithReports = WorkReport::distinct('employee_id')
            ->count('employee_id');

        $reports = WorkReport::with(['employee', 'photos'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('description', 'like', '%' . $search . '%')
                        ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                            $employeeQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($employeeId, function ($query) use ($employeeId) {
                $query->where('employee_id', $employeeId);
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->where(function ($query) {
                $query->where('account_status', User::STATUS_APPROVED)
                    ->orWhereNull('account_status');
            })
            ->orderBy('name')
            ->get();

        return view('manager.reports.index', compact(
            'reports',
            'employees',
            'totalReports',
            'todayReports',
            'totalPhotos',
            'totalEmployeesWithReports',
            'search',
            'employeeId',
            'dateFrom',
            'dateTo'
        ));
    }

    public function destroy(WorkReport $report)
    {
        foreach ($report->photos as $photo) {
            if ($photo->photo && Storage::disk('public')->exists($photo->photo)) {
                Storage::disk('public')->delete($photo->photo);
            }

            $photo->delete();
        }

        if ($report->photo && Storage::disk('public')->exists($report->photo)) {
            Storage::disk('public')->delete($report->photo);
        }

        $employeeName = $report->employee->name ?? 'Karyawan';

        $report->delete();

        return redirect()->route('manager.reports.index')
            ->with('success', 'Report kerja dari ' . $employeeName . ' berhasil dihapus.');
    }

    public function photo(WorkReport $report)
    {
        $photoPath = $report->photo;

        if (!$photoPath && $report->photos()->exists()) {
            $photoPath = $report->photos()->first()->photo;
        }

        if (!$photoPath || !Storage::disk('public')->exists($photoPath)) {
            abort(404, 'Foto report tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($photoPath));
    }

    public function photoDownload(WorkReport $report)
    {
        $photoPath = $report->photo;

        if (!$photoPath && $report->photos()->exists()) {
            $photoPath = $report->photos()->first()->photo;
        }

        if (!$photoPath || !Storage::disk('public')->exists($photoPath)) {
            abort(404, 'Foto report tidak ditemukan.');
        }

        return Storage::disk('public')->download($photoPath);
    }

    public function photoItem(WorkReportPhoto $photo)
    {
        if (!$photo->photo || !Storage::disk('public')->exists($photo->photo)) {
            abort(404, 'Foto report tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($photo->photo));
    }

    public function photoItemDownload(WorkReportPhoto $photo)
    {
        if (!$photo->photo || !Storage::disk('public')->exists($photo->photo)) {
            abort(404, 'Foto report tidak ditemukan.');
        }

        return Storage::disk('public')->download($photo->photo);
    }
}