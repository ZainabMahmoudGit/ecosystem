<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;

Route::apiResource('countries', CountryController::class);
Route::apiResource('cities', CityController::class);
