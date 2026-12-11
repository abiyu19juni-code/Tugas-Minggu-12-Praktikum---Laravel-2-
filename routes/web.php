<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:web')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1,login')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1,register')->name('register.store');
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->whereNumber('id')->name('tasks.edit');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->whereNumber('id')->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->whereNumber('id')->name('tasks.delete');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
