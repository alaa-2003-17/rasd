<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\SupervisorController;

// صفحة البداية تحوّل لتسجيل الدخول
Route::get('/', function () {
    return redirect()->route('login');
});

// مسارات تسجيل الدخول والخروج
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// مسارات المهندس (Engineer)
Route::middleware(['auth', 'role:Engineer'])->prefix('engineer')->name('engineer.')->group(function () {
    Route::get('/dashboard', [EngineerController::class, 'dashboard'])->name('dashboard');
    Route::get('/assessments/create', [EngineerController::class, 'create'])->name('assessments.create');
    Route::post('/assessments', [EngineerController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/{id}/edit', [EngineerController::class, 'edit'])->name('assessments.edit');
    Route::put('/assessments/{id}', [EngineerController::class, 'update'])->name('assessments.update');
    Route::get('/neighborhoods/{governorate_id}', [EngineerController::class, 'getNeighborhoods'])->name('neighborhoods');
});

// مسارات المشرف (Supervisor)
Route::middleware(['auth', 'role:Supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/dashboard', [SupervisorController::class, 'dashboard'])->name('dashboard');
    Route::get('/assessments/{id}/review', [SupervisorController::class, 'review'])->name('assessments.review');
    Route::post('/assessments/{id}/approve', [SupervisorController::class, 'approve'])->name('assessments.approve');
    Route::post('/assessments/{id}/return', [SupervisorController::class, 'returnForRevision'])->name('assessments.return');
    Route::get('/users', [SupervisorController::class, 'users'])->name('users');
    Route::post('/users', [SupervisorController::class, 'storeUser'])->name('users.store');
    Route::get('/statistics', [SupervisorController::class, 'statistics'])->name('statistics');
    Route::get('/assessments/{id}/pdf', [SupervisorController::class, 'downloadPdf'])->name('assessments.pdf');
});
