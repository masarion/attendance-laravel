<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Management\EmployeeController;
use App\Http\Controllers\Management\WorkplaceController;
use App\Http\Controllers\Management\AttendanceController;

// 打刻画面（認証不要）
Route::get('/scan/{token}', [ScanController::class, 'show'])->name('scan.show');
Route::post('/scan/{token}', [ScanController::class, 'store'])->name('scan.store');

// 管理画面（認証必須）
Route::middleware(['auth'])->prefix('management')->name('management.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employees', EmployeeController::class);
    Route::get('employees/{employee}/qr', [EmployeeController::class, 'qr'])->name('employees.qr');
    Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');

    Route::resource('workplaces', WorkplaceController::class);

    Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');
});

// 認証ルート（Breeze）
require __DIR__.'/auth.php';

// ルートアクセス：認証済みはダッシュボード、未認証はログイン
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('management.dashboard')
        : redirect()->route('login');
});
