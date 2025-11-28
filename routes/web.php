<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');

Route::resource('projects', ProjectController::class);
Route::resource('tasks', TaskController::class);

// Special route for task reordering
Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');