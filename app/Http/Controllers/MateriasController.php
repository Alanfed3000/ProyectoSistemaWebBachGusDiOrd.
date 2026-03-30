<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia; // ⚠️ IMPORTANTE: No olvides importar el modelo

class MateriasController extends Controller
{
    // [R]EAD: Listar
    public function index()
    {
        $materias = Materia::all();
        return view('cpanel.materia.index-materias', compact('materias'));
    }

    // [C]REATE (Vista)
    public function create()
    {
        // Cambiamos el nombre de la vista a 'create-materias'
        return view('cpanel.materia.create-materias');
    }

    // [C]REATE (Guardar)
    public function store(Request $request)
    {
        $request->validate([
            'nombre_materia' => 'required|string|max:255',
            'codigo' => 'required|string|max:50|unique:materias',
            'creditos' => 'required|integer',
        ]);

        Materia::create($request->all());

        return redirect()->route('materias.index')->with('success', 'Materia creada exitosamente.');
    }

    // [U]PDATE (Vista)
    public function edit(Materia $materia)
    {
        return view('cpanel.materia.edit-materias', compact('materia'));
    }

    // [U]PDATE (Guardar cambios)
    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'nombre_materia' => 'required|string|max:255',
            'codigo' => 'required|string|max:50',
            'creditos' => 'required|integer',
        ]);

        $materia->update($request->all());

        return redirect()->route('materias.index')->with('success', 'Materia actualizada exitosamente.');
    }

    // [D]ELETE
    public function destroy(Materia $materia)
    {
        $materia->delete();
        return redirect()->route('materias.index')->with('success', 'Materia eliminada exitosamente.');
    }
}
