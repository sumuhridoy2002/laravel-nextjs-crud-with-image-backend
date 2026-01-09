<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user(); # Used for getting auth user from next useAuth hook
});

Route::apiResource('tasks', TaskController::class)->middleware(['auth:sanctum']);