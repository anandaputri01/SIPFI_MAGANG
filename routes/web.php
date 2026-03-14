<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\ReportController;

Route::get('/', function () {
    $laporanSelesai = \App\Models\Report::where('status', 'Selesai')->count();
    $laporanDiproses = \App\Models\Report::where('status', 'Diproses')->count();
    $laporanMenunggu = \App\Models\Report::where('status', 'Menunggu')->count();
    $totalAduan = \App\Models\Report::count();

    $minDate = \App\Models\Report::min('tanggal_laporan');
    $maxDate = \App\Models\Report::max('tanggal_laporan');

    return view('welcome', compact('laporanSelesai', 'laporanDiproses', 'laporanMenunggu', 'totalAduan', 'minDate', 'maxDate'));
});

Route::get('/lapor', [ReportController::class, 'index'])->name('lapor');
Route::post('/lapor', [ReportController::class, 'store']);
Route::get('/lapor/{report}/success', [ReportController::class, 'laporSuccess'])->name('lapor.success');
Route::get('/lapor/{report}/download', [ReportController::class, 'downloadBlankoPublic'])->name('lapor.download');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [ReportController::class, 'adminDashboard']);

    Route::get('/admin/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/admin/reports/{report}/blanko', [ReportController::class, 'exportBlanko'])->name('reports.blanko');
    Route::get('/admin/reports', [ReportController::class, 'adminReports']);
    Route::get('/admin/reports/{report}', [ReportController::class, 'showReport']);
    Route::patch('/admin/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.update-status');
    Route::get('/admin/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::patch('/admin/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::patch('/admin/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::delete('/admin/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});
