<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index'])->name('home');
// Public contact submission
Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');

// Private owner inbox
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/inbox', [ContactMessageController::class, 'index'])->name('inbox.index');
    Route::patch('/inbox/{contactMessage}/read', [ContactMessageController::class, 'markAsRead'])->name('inbox.read');
    Route::delete('/inbox/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('inbox.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get('/projects/manage', [ProjectController::class, 'manage'])->name('projects.manage');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

require __DIR__.'/settings.php';
