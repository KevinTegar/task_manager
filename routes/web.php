<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => redirect()->route('login'));
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.register');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
    Route::get('/project/create', [ProjectController::class, 'create'])->name('project.create');
    Route::post('/project/store', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');
    Route::get('/project/{id}/edit', [ProjectController::class, 'edit'])->name('project.edit');  
    Route::put('/project/{id}', [ProjectController::class, 'update'])->name('project.update');
    Route::get('/task', [TaskController::class, 'index'])->name('task.index');
    Route::get('/task/kanban', [TaskController::class, 'kanban'])->middleware('role:admin')->name('task.kanban');
    Route::get('/task/create', [TaskController::class, 'create'])->name('task.create');
    Route::post('/task/store', [TaskController::class, 'store'])->name('task.store');
    Route::get('/task/{id}', [TaskController::class, 'show'])->name('task.show');
    Route::get('/task/{id}/detail', [TaskController::class, 'detail'])->name('task.detail');
    Route::get('/task/{id}/edit', [TaskController::class, 'edit'])->name('task.edit');
    Route::put('/task/{id}', [TaskController::class, 'update'])->name('task.update');
    Route::get('/task/{id}/detail-data', [TaskController::class, 'getTaskDetail'])->name('task.detailData');
    Route::post('/task/{id}/update-status', [TaskController::class, 'updateStatus'])->name('task.updateStatus');
    Route::post('/task/{id}/update-field', [TaskController::class, 'updateField'])->name('task.updateField');
    Route::post('/task/{id}/duplicate', [TaskController::class, 'duplicate'])->name('task.duplicate');
    Route::post('/task/{id}/approve', [TaskController::class, 'approveTask'])->middleware('role:admin')->name('task.approve');
    Route::post('/task/{id}/upload-file', [TaskController::class, 'uploadFile'])->name('task.uploadFile');
    Route::delete('/task/{taskId}/file/{fileId}', [TaskController::class, 'deleteFile'])->name('task.deleteFile');
    Route::delete('/task/{id}', [TaskController::class, 'destroy'])->name('task.destroy');
    Route::post('/task/bulk-delete', [TaskController::class, 'bulkDelete'])->name('task.bulkDelete');
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::get('/report', [ReportController::class, 'index'])->name('report.index');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});