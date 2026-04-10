<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DispensationController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('attendance', AttendanceController::class);
        Route::get('/attendance/dispensations/pending', [AttendanceController::class, 'pendingDispensations'])->name('attendance.dispensations.pending');
        Route::post('/attendance/{attendance}/dispensation/process', [AttendanceController::class, 'processDispensation'])->name('attendance.dispensation.process');
        Route::get('/dispensasi', [DispensationController::class, 'index'])->name('dispensasi.index');
        Route::get('/dispensasi/{dispensation}', [DispensationController::class, 'show'])->name('dispensasi.show');
        Route::patch('/dispensasi/{dispensation}', [DispensationController::class, 'update'])->name('dispensasi.update');
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');
    });
    
    Route::middleware('role:siswa')->group(function () {
        Route::get('/absensi-saya', [\App\Http\Controllers\SiswaController::class, 'myAttendance'])->name('siswa.attendance');
        Route::get('/dispensasi-saya', [\App\Http\Controllers\SiswaController::class, 'myDispensasi'])->name('siswa.dispensasi');
        Route::get('/dispensasi-saya/ajukan', [\App\Http\Controllers\SiswaController::class, 'requestDispensasi'])->name('siswa.dispensasi.request');
        Route::get('/absensi/{attendance}/dispensasi/create', [\App\Http\Controllers\SiswaController::class, 'createDispensasi'])->name('siswa.dispensasi.create');
        Route::post('/absensi/{attendance}/dispensasi', [\App\Http\Controllers\SiswaController::class, 'storeDispensasi'])->name('siswa.dispensasi.store');
        Route::post('/attendance/{attendance}/dispensation/request', [AttendanceController::class, 'requestDispensation'])->name('attendance.dispensation.request');
    });
});

Route::get('/api/students/search', [\App\Http\Controllers\StudentController::class, 'search'])->name('students.search');
