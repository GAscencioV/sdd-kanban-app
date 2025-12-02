<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BoardController;

Route::get('/', function () {
    return to_route('boards.index');
});

Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
Route::post('/boards', [BoardController::class, 'store'])->name('boards.store');
Route::get('/boards/{id}', [BoardController::class, 'show'])->name('boards.show');

use App\Http\Controllers\TaskController;
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::put('/tasks/{id}/move', [TaskController::class, 'move'])->name('tasks.move');

use App\Http\Controllers\ColumnController;
Route::post('/columns', [ColumnController::class, 'store'])->name('columns.store');
