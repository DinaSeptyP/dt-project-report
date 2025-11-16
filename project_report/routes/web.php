<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/report', [ProjectController::class, 'report'])->name('projects.report');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fetch notifikasi (JSON)
    Route::get('/notifications/fetch', [NotificationController::class, 'fetch'])
        ->name('notifications.fetch');

    // Mark notifikasi sebagai read (POST)
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.markAsRead');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('projects', ProjectController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::post('projects/{project}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('projects/{project}/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('notifications/{notification}/read', [CommentController::class, 'markAsRead'])->name('notifications.read');
});

Route::post('/comments/{id}/mark-as-read', [CommentController::class, 'markAsRead'])
    ->name('comments.markAsRead');

Route::prefix('projects/{project}')->group(function () {
    Route::get('comments/fetch', [CommentController::class, 'fetch'])->name('comments.fetch');
    Route::post('comments/mark-all-read', [CommentController::class, 'markAllRead'])->name('comments.markAllRead');
});

// Fetch notifikasi (JSON)
Route::get('/notifications/fetch', [NotificationController::class, 'fetch'])
    ->name('notifications.fetch');

// Mark notifikasi sebagai read (POST)
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markAsRead');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

require __DIR__ . '/auth.php';
