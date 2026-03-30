<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Docente;

class DocentesController extends Controller
{
// [R]EAD - Muestra la tabla de docentes
    public function index()
    {
        $docentes = Docente::all();
        return view('cpanel.docentes.indexdocentes', compact('docentes'));
    }

    // [C]REATE - Procesa el formulario de creación
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'empresa' => 'required|string|max:255', // Asumo que "empresa" en el modal es "materia_principal"
            'telefono' => 'nullable|string|max:20',
        ]);

        Docente::create([
            'nombre_completo' => $request->nombre,
            'materia_principal' => $request->empresa,
            'telefono' => $request->telefono,
        ]);

        return redirect()->route('docentes.index')->with('success', 'Docente creado exitosamente.');
    }

    // ------------------------------------------------------------------
    // FUNCIONALIDADES DE MODIFICAR Y ELIMINAR
    // ------------------------------------------------------------------

    // [U]PDATE (Edit) - Muestra el formulario de edición
    public function edit(Docente $docente)
    {
        // BUSCA: resources/views/cpanel/docentes/docentes-edit.blade.php
        return view('cpanel.docentes.docentes-edit', compact('docente'));
    }

    // [U]PDATE (Update) - Procesa la actualización
    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'materia_principal' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
        ]);

        $docente->update([
            'nombre_completo' => $request->nombre_completo,
            'materia_principal' => $request->materia_principal,
            'telefono' => $request->telefono,
        ]);

        return redirect()->route('docentes.index')->with('success', 'Docente modificado exitosamente.');
    }

    // [D]ELETE - Elimina un docente
    public function destroy(Docente $docente)
    {
        $docente->delete();

        return redirect()->route('docentes.index')->with('success', 'Docente eliminado exitosamente.');
    }
    public function exportarExcel()
    {
        $docentes = Docente::all();

        if ($docentes->isEmpty()) {
            return redirect()->route('docentes.index')->with('error', 'No hay docentes para exportar.');
        }

        // Nombre del archivo de salida
        $filename = "reporte_docentes_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-Type"              => "text/csv",
            "Content-Disposition"       => "attachment; filename=$filename",
            "Pragma"                    => "no-cache",
            "Cache-Control"             => "must-revalidate, post-check=0, pre-check=0",
            "Expires"                   => "0"
        ];

        $callback = function() use ($docentes) {
            // Encabezados del archivo CSV
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID',
                'Nombre Completo',
                'Materia Principal',
                'Telefono',
                'Fecha de Creacion' // Agregamos más columnas
            ]);

            // Datos de cada docente
            foreach ($docentes as $docente) {
                fputcsv($file, [
                    $docente->id,
                    $docente->nombre_completo,
                    $docente->materia_principal,
                    $docente->telefono,
                    $docente->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
