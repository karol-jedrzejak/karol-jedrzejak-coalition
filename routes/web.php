<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

use Illuminate\Support\Facades\Route;

// Projects //

Route::resource('projects', ProjectController::class);
Route::get('projects/del_confirmation/{project}', [ProjectController::class, 'del_confirmation'])->where(['project' => '[0-9]+'])->name('projects.del_confirmation');

// Tasks //

Route::resource('projects.tasks', TaskController::class)->where(['id' => '[0-9]+'])->shallow();
Route::get('projects/tasks/del_confirmation/{task}', [TaskController::class, 'del_confirmation'])->where(['task' => '[0-9]+'])->name('projects.tasks.del_confirmation');
Route::post('projects/tasks/reorder', [TaskController::class, 'reorder'])->name('projects.tasks.reorder');

// Welcome //

Route::get('/', function () {
    return view('welcome');
});
