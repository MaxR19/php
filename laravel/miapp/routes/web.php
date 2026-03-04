<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', fn () => 'Hola Laravel');
*/

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
