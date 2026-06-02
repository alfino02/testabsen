<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| VegiePack Absensi Routes
|--------------------------------------------------------------------------
*/

// ── ADMIN ROUTES ──────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Pengaturan Absensi
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'saveSettings'])->name('settings.save');

    // QR Code Management
    Route::post('/qr/generate', [AdminController::class, 'generateQr'])->name('qr.generate');
    Route::get('/qr/{qrCode}', [AdminController::class, 'showQr'])->name('qr.show');

    // Karyawan
    Route::get('/employees', [AdminController::class, 'employees'])->name('employees');
    Route::post('/employees', [AdminController::class, 'storeEmployee'])->name('employees.store');
    Route::delete('/employees/{employee}', [AdminController::class, 'destroyEmployee'])->name('employees.destroy');

    // Laporan
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
});

// ── USER / KARYAWAN ROUTES ─────────────────────────────────────────────────
Route::prefix('absen')->name('user.')->group(function () {
    // Landing page karyawan
    Route::get('/', [AttendanceController::class, 'userDashboard'])->name('dashboard');

    // Scan QR Code - karyawan buka link dari QR
    Route::get('/scan/{token}', [AttendanceController::class, 'scanPage'])->name('scan');

    // Proses submit absensi (AJAX)
    Route::post('/process', [AttendanceController::class, 'processAttendance'])->name('process');
});

// ── ROOT REDIRECT ──────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});
