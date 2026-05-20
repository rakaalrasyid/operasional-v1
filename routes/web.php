<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\TaskController as ManagerTaskController;
use App\Http\Controllers\Manager\WorkReportController as ManagerWorkReportController;
use App\Http\Controllers\Manager\AttendanceController as ManagerAttendanceController;
use App\Http\Controllers\Manager\EmployeeController as ManagerEmployeeController;
use App\Http\Controllers\Manager\OfficeLocationController as ManagerOfficeLocationController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;
use App\Http\Controllers\Employee\WorkReportController as EmployeeWorkReportController;
use App\Http\Controllers\Employee\AttendanceController as EmployeeAttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'manager') {
        return redirect()->route('manager.dashboard');
    }

    return redirect()->route('employee.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/tugas', [ManagerTaskController::class, 'index'])->name('tasks.index');
        Route::get('/tugas/create', [ManagerTaskController::class, 'create'])->name('tasks.create');
        Route::post('/tugas', [ManagerTaskController::class, 'store'])->name('tasks.store');

        Route::get('/report-karyawan', [ManagerWorkReportController::class, 'index'])->name('reports.index');
        Route::delete('/report-karyawan/{report}', [ManagerWorkReportController::class, 'destroy'])->name('reports.destroy');

        Route::get('/report-karyawan/{report}/foto', [ManagerWorkReportController::class, 'photo'])->name('reports.photo');
        Route::get('/report-karyawan/{report}/foto/download', [ManagerWorkReportController::class, 'photoDownload'])->name('reports.photo-download');

        Route::get('/report-karyawan/foto/{photo}', [ManagerWorkReportController::class, 'photoItem'])->name('reports.photo-item');
        Route::get('/report-karyawan/foto/{photo}/download', [ManagerWorkReportController::class, 'photoItemDownload'])->name('reports.photo-item-download');

        Route::get('/absensi-karyawan', [ManagerAttendanceController::class, 'index'])->name('attendances.index');
        Route::get('/absensi-karyawan/{attendance}/{type}/foto', [ManagerAttendanceController::class, 'photo'])->name('attendances.photo');

        Route::get('/data-karyawan', [ManagerEmployeeController::class, 'index'])->name('employees.index');
        Route::delete('/data-karyawan/{employee}', [ManagerEmployeeController::class, 'destroy'])->name('employees.destroy');

        Route::get('/lokasi-kantor', [ManagerOfficeLocationController::class, 'edit'])->name('office-location.edit');
        Route::put('/lokasi-kantor', [ManagerOfficeLocationController::class, 'update'])->name('office-location.update');
    });

Route::middleware(['auth', 'role:karyawan'])
    ->prefix('karyawan')
    ->name('employee.')
    ->group(function () {
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');

        Route::get('/tugas-hari-ini', [EmployeeTaskController::class, 'index'])->name('tasks.index');

        Route::get('/report-kerja', [EmployeeWorkReportController::class, 'index'])->name('reports.index');
        Route::post('/report-kerja', [EmployeeWorkReportController::class, 'store'])->name('reports.store');

        Route::get('/absensi', [EmployeeAttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/absensi/masuk', [EmployeeAttendanceController::class, 'checkIn'])->name('attendances.checkin');
        Route::post('/absensi/pulang', [EmployeeAttendanceController::class, 'checkOut'])->name('attendances.checkout');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';