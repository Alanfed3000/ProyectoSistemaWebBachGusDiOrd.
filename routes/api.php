<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocentesController;
use App\Http\Controllers\MateriasController;
use App\Http\Controllers\ReportesController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/


Route::apiResource('dashboard', DashboardController::class);
Route::apiResource('docente', DocentesController::class);
Route::apiResource('materias', MateriasController::class);
Route::apiResource('reportes', ReportesController::class);
