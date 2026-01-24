<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::resource('tasks', TaskController::class);
Route::post('tasks/{task}/concluir', [TaskController::class, 'concluir'])->name('tasks.concluir');
Route::post('tasks/{task}/pendente', [TaskController::class, 'pendente'])->name('tasks.pendente');