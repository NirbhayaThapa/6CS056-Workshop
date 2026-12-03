<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;


Route::get('/', function () {
    return redirect('/tasks');
});


Route::get('/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');


Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');


Route::get('/tasks/{task}/delete', [TaskController::class, 'delete'])
    ->name('tasks.delete');


Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');