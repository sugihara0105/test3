<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;

Route::get('/weight_logs', [WeightController::class, 'admin']);
Route::post('/weight_logs', [WeightController::class, 'admin']);
Route::get('/register/step1', [WeightController::class, 'register1']);
Route::post('/register/step1', [WeightController::class, 'register1']);
Route::post('/register/step2', [WeightController::class, 'register2']);
Route::get('/login', [WeightController::class, 'login']);
Route::post('/login', [WeightController::class, 'login']);
Route::post('/logout', [WeightController::class, 'login']);