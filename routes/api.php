<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\VilleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/villes', [VilleController::class, 'index']);
Route::get('/villes/{ville}', [VilleController::class, 'show']);
Route::get('/options', [OptionController::class, 'index']);
Route::get('/options/{option}', [OptionController::class, 'show']);
Route::get('/trajets', [TrajetController::class, 'index']);
Route::get('/trajets/{trajet}', [TrajetController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/villes', [VilleController::class, 'store']);
    Route::post('/options', [OptionController::class, 'store']);

    Route::post('/trajets', [TrajetController::class, 'store']);
    Route::put('/trajets/{trajet}', [TrajetController::class, 'update']);
    Route::delete('/trajets/{trajet}', [TrajetController::class, 'destroy']);
});