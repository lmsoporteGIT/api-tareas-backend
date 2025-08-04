<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;

// 🔓 Ruta pública para login con API Tokens
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->get('/me/tasks', [TaskController::class, 'myTasks']);

// 🔐 Ruta protegida para obtener el usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 🔐 Rutas protegidas para tareas asociadas a un usuario autenticado
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users/{user}/tasks', [TaskController::class, 'index']);
    Route::post('/users/{user}/tasks', [TaskController::class, 'store']);
    Route::put('/tasks/{task}', [TaskController::class, 'update']);
    Route::put('/modificar/{task}', [TaskController::class, 'modificar']);
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy']);
    Route::post('/me/tasks', [TaskController::class, 'storeMyTask']);

    // Cierre de sesión
    Route::post('/logout', [AuthController::class, 'logout']);
});

// 🔓 Ruta pública para listar todas las tareas (sin autenticación)
Route::get('/listar', [TaskController::class, 'listAll']);