<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Obtiene los datos de docentes por materia y los pasa a la vista.
     */
    public function mostrarDashboard()
    {
        // 1. Obtener datos dinámicos de la BD
        // Cuenta el número de docentes agrupados por su materia principal.
        $datos = Docente::select('materia_principal', DB::raw('count(*) as total'))
            ->groupBy('materia_principal')
            ->pluck('total', 'materia_principal')
            ->all();

        // 2. Separar los datos en etiquetas (materias) y valores (conteos)
        $materias = array_keys($datos);
        $conteos = array_values($datos);

        // 3. Pasar los arrays de datos a la vista
        return view('cpanel.dashboard', compact('materias', 'conteos'));
    }
}
