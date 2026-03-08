<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\ReportController;

Route::get('/', function () {
    $laporanSelesai = \App\Models\Report::where('status', 'Selesai')->count();
    $totalAduan = \App\Models\Report::count();
    return view('welcome', compact('laporanSelesai', 'totalAduan'));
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
    Route::delete('/admin/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});
