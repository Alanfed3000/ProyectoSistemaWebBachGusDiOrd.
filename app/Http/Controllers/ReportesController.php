<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use PDF;
use Illuminate\Http\Request;

class ReportesController extends Controller
{
    public function GenerarPDF()
    {
        $docentes = DB::table('docentes')->get();
        $pdf = PDF::loadView('cpanel.reportes.pdfDocentes', [
            'docentes' => $docentes
        ]);
        return $pdf->stream('reporte_docentes.pdf');
    }
}
