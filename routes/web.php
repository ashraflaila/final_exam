<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('cms/admin')->group(function(){

    Route::resource('categories', CategoryController::class);

    // Task routes
    Route::get('tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');
    Route::post('tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    Route::delete('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');
    Route::resource('tasks', TaskController::class);

});
