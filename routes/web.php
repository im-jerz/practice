<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::get('register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('register', [AuthController::class, 'register'])->middleware('guest');

Route::get('login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('verify-email', [AuthController::class, 'showVerify'])->name('verify.show');
Route::post('verify-email', [AuthController::class, 'verify'])->name('verify');
Route::post('verify-email/resend', [AuthController::class, 'resendCode'])->name('verify.resend');
Route::get('verify-email/dashboard', [AuthController::class, 'showVerifyFromDashboard'])->name('verify.dashboard')->middleware('auth');

Route::post('tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])
    ->name('tasks.toggleStatus');

Route::resource('tasks', TaskController::class);
