<?php

use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\TrajetController;
use App\Http\Controllers\Api\VilleController;
use Illuminate\Support\Facades\Route;

Route::apiResource('villes', VilleController::class)->only(['index', 'show']);
Route::apiResource('options', OptionController::class)->only(['index', 'show']);
Route::apiResource('trajets', TrajetController::class)->only(['index', 'show']);