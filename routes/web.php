<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController as LoginController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'dashboard'])->name('dashboard');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.page');
Route::post('/login', [LoginController::class, 'Weblogin'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'Weblogout'])->name('logout');


// Protected routes
Route::middleware('web.login')->group(function() {
    Route::get('/dashboard', [TaskController::class, 'dashboard'])->name('dashboard');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks/store', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

    Route::post('/task/{task}/comments', [CommentController::class, 'store'])->name('tasks.comments.store');
    Route::put('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

    Route::resource('users', UserController::class)->middleware('role:admin');

});
