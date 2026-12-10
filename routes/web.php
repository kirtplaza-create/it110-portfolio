<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public portfolio & contact submission
Route::get('/', [ProjectController::class, 'index'])->name('home');

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Authenticated owner routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // Project management
    Route::get('/projects/manage', [ProjectController::class, 'manage'])->name('projects.manage');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // Private owner inbox
    Route::get('/inbox', [ContactMessageController::class, 'index'])->name('inbox.index');
    Route::patch('/inbox/{contactMessage}/read', [ContactMessageController::class, 'markAsRead'])->name('inbox.read');
    Route::delete('/inbox/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('inbox.destroy');
});

require __DIR__.'/settings.php';
