<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cars/create', [CarController::class, 'create']);
Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/delete/{id}', [CarController::class, 'destroy']);
Route::get('/cars/edit/{id}', [CarController::class, 'edit']);
Route::post('/cars/update/{id}', [CarController::class, 'update']);