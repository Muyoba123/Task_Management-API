<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', [AuthController::class, 'logout']);

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('projects', ProjectController::class);
        Route::apiResource('tasks', TaskController::class);
        
        // Project employee management
        Route::post('projects/{id}/assign-employee', [ProjectController::class, 'assignEmployee']);
        Route::delete('projects/{project}/remove-employee/{user}', [ProjectController::class, 'removeEmployee']);
        
        // Project progress
        Route::get('projects/{id}/progress', [ProjectController::class, 'getProgress']);
    });

    // Employee routes
    Route::middleware('role:employee')->group(function () {
        Route::get('my-tasks', [TaskController::class, 'myTasks']);
        Route::patch('tasks/{task}/complete', [TaskController::class, 'markComplete']);
        Route::get('my-projects', [ProjectController::class, 'myProjects']);
    });
});


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
