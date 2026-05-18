<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;

// Direct route without controller
Route::get('/dashboard', function () {
    $stats = [
        'total_tasks' => Task::count(),
        'pending_tasks' => Task::where('status', 'pending')->count(),
        'completed_tasks' => Task::where('status', 'completed')->count(),
        'failed_tasks' => Task::where('status', 'failed')->count(),
        'recent_tasks' => Task::latest()->take(10)->get(),
        'priority_breakdown' => [
            'urgent' => Task::where('priority', 'urgent')->count(),
            'high' => Task::where('priority', 'high')->count(),
            'medium' => Task::where('priority', 'medium')->count(),
            'low' => Task::where('priority', 'low')->count(),
        ]
    ];
    
    return view('dashboard', $stats);
})->name('dashboard')->middleware('auth');

// Login routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Home route
Route::get('/', function () {
    return view('welcome');
});