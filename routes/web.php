<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('dashboard');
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

Route::get('/dashboard', function () {
    $user = Auth::user();
    $now = now();
    $weekStart = (clone $now)->startOfWeek();
    $weekEnd = (clone $now)->endOfWeek();

    $stats = [
        'due_this_week' => $user->tasks()
            ->whereBetween('due_date', [$weekStart, $weekEnd])
            ->where('status', '!=', 'completed')
            ->count(),
        'overdue' => $user->tasks()
            ->where('due_date', '<', $now)
            ->where('status', '!=', 'completed')
            ->count(),
        'done_this_week' => $user->tasks()
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$weekStart, $weekEnd])
            ->count(),
        'total_completed' => $user->tasks()
            ->where('status', 'completed')
            ->count(),
    ];

    $priorityCounts = $user->tasks()
        ->where('status', '!=', 'completed')
        ->selectRaw('priority, count(*) as count')
        ->groupBy('priority')
        ->pluck('count', 'priority')
        ->toArray();

    $priorityCounts = array_merge(['high' => 0, 'medium' => 0, 'low' => 0], $priorityCounts);
    $priorityMax = max(1, max($priorityCounts));

    $statusCounts = $user->tasks()
        ->selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status')
        ->toArray();

    $statusCounts = array_merge(['pending' => 0, 'in_progress' => 0, 'completed' => 0], $statusCounts);
    $totalTasks = array_sum($statusCounts);

    $currentMonth = (int)$now->format('n');
    $currentYear = (int)$now->format('Y');
    $daysInMonth = (int)$now->format('t');
    $firstDayOfWeek = (int)(clone $now)->startOfMonth()->format('w');
    $monthName = (clone $now)->format('F');

    $monthTasks = $user->tasks()
        ->whereMonth('due_date', $currentMonth)
        ->whereYear('due_date', $currentYear)
        ->where('status', '!=', 'completed')
        ->get(['due_date'])
        ->groupBy(fn($t) => (int)$t->due_date->format('j'));

    return view('pages.dashboard', compact(
        'stats', 'priorityCounts', 'priorityMax',
        'statusCounts', 'totalTasks', 'currentMonth', 'currentYear',
        'daysInMonth', 'firstDayOfWeek', 'monthTasks', 'monthName'
    ));
})->name('dashboard')->middleware('auth');

Route::get('/calendar', function () {
    return view('pages.calendar');
})->name('calendar')->middleware('auth');

Route::get('/collab', function () {
    return view('pages.collab');
})->name('collab')->middleware('auth');

Route::get('/settings', function () {
    return view('pages.settings');
})->name('settings')->middleware('auth');

Route::get('/profile', function () {
    return view('pages.profile');
})->name('profile')->middleware('auth');
