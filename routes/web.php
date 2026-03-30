<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocentesController;
use App\Http\Controllers\MateriasController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\DashboardController;

Route::prefix('admon')->group(function () {

    Route::get('/', [DashboardController::class, 'mostrarDashboard'])->name('dashboard');


    Route::get('/contenidos', function () {
        return view('cpanel.inicio');
    })->name('contenidos');

    Route::get('/alumnos', function () {
        return view('cpanel.alumnos');
    })->name('alumnos');

    Route::get('/foros', function () {
        return view('cpanel.foros');
    })->name('foros');

    Route::get('/horario', function () {
        return view('cpanel.horario');
    })->name('horario');

    Route::get('/tareas', function () {
        return view('cpanel.tareas');
    })->name('tareas');

    Route::get('docentes/exportar', [DocentesController::class, 'exportarExcel'])->name('docentes.exportar');

    Route::resource('docentes', DocentesController::class);

    Route::resource('materias', MateriasController::class);

    // Mantenemos la ruta de reportes PDF si es necesaria
    Route::get('reportes/pdfDocentes', [ReportesController::class, 'GenerarPDF'])->name('reportes.pdf');

});
