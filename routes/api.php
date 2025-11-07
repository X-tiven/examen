<?php

use App\Http\Controllers\OrmController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/relaciones', [OrmController::class, 'test']);

Route::apiResource('/role', RoleController::class);
Route::apiResource('/user', UserController::class);