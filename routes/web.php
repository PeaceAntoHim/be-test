<?php

use Illuminate\Support\Facades\Route;
// routes/web.php

use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'home']);

Route::get('/task1', [TaskController::class, 'task1']);
Route::post('/task1', [TaskController::class, 'processTask1']);

Route::get('/task2', [TaskController::class, 'task2']);
Route::post('/task2', [TaskController::class, 'processTask2']);

Route::get('/task3', [TaskController::class, 'task3']);
Route::post('/task3', [TaskController::class, 'processTask3']);