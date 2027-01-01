<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {

    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    
    Route::apiResource('tasks', TaskController::class)->names([
    'index' => 'api.tasks.index',
    'store' => 'api.tasks.store',
    'show' => 'api.tasks.show',
    'update' => 'api.tasks.update',
    'destroy' => 'api.tasks.destroy',
]);

    
Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
    ->name('api.tasks.status');
});
