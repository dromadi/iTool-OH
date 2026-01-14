<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/admin', [PageController::class, 'admin'])->name('admin');
Route::post('/admin/users', [PageController::class, 'storeUser'])->name('admin.users.store');
Route::post('/admin/users/{id}/role', [PageController::class, 'updateUserRole'])->name('admin.users.role');
Route::post('/admin/tool-types', [PageController::class, 'storeToolType'])->name('admin.tool-types.store');
Route::post('/admin/servers', [PageController::class, 'storeServer'])->name('admin.servers.store');
Route::get('/report', [PageController::class, 'report'])->name('report');
Route::get('/role', [PageController::class, 'role'])->name('role');
Route::get('/workflow/peminjaman', [WorkflowController::class, 'peminjaman'])->name('workflow.peminjaman');

Route::get('/peminjaman', [LoanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/create', [LoanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [LoanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/{id}', [LoanController::class, 'show'])->name('peminjaman.show');
Route::post('/peminjaman/{id}/submit', [LoanController::class, 'submit'])->name('peminjaman.submit');
Route::post('/peminjaman/{id}/approve', [LoanController::class, 'approve'])->name('peminjaman.approve');
Route::post('/peminjaman/{id}/reject', [LoanController::class, 'reject'])->name('peminjaman.reject');
Route::post('/peminjaman/{id}/availability', [LoanController::class, 'availability'])->name('peminjaman.availability');
Route::post('/peminjaman/{id}/mark-available', [LoanController::class, 'markAvailable'])->name('peminjaman.mark-available');
Route::post('/peminjaman/{id}/mark-unavailable', [LoanController::class, 'mark-unavailable'])->name('peminjaman.mark-unavailable');
Route::post('/peminjaman/{id}/prepare', [LoanController::class, 'prepare'])->name('peminjaman.prepare');
Route::post('/peminjaman/{id}/mobilize', [LoanController::class, 'mobilize'])->name('peminjaman.mobilize');
Route::post('/peminjaman/{id}/return', [LoanController::class, 'returnTool'])->name('peminjaman.return');

Route::post('/set-role', [SessionController::class, 'setRole'])->name('set-role');
Route::post('/set-area', [SessionController::class, 'setArea'])->name('set-area');
