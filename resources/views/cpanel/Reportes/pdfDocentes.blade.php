<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Docentes - {{ date('d/m/Y') }}</title>
    <style>
        /* Estilos generales para el documento PDF */
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            font-size: 10pt;
        }

        /* Título del Reporte */
        .report-header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .report-header h1 {
            font-size: 16pt;
            margin: 0;
            color: #333;
        }
        .report-header p {
            font-size: 10pt;
            margin: 5px 0 0;
            color: #666;
        }

        /* Estilos de la tabla */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .data-table thead th {
            background-color: #f2f2f2;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9pt;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="report-header">
    <h1>REPORTE DE PERSONAL DOCENTE</h1>
    <p>Fecha de Generación: {{ date('d/m/Y') }} | Total de Registros: {{ $docentes->count() }}</p>
</div>

<table class="data-table">
    <thead>
    <tr>
        <th style="width: 5%;" class="text-center">ID</th>
        <th style="width: 40%;">Nombre Completo</th>
        <th style="width: 35%;">Materia Principal</th>
        <th style="width: 20%;">Teléfono</th>
        {{-- ¡Columna de Acciones eliminada para el PDF! --}}
    </tr>
    </thead>

    <tbody>
    @forelse($docentes as $docente)
        <tr>
            <td class="text-center">{{ $docente->id }}</td>
            <td>{{ $docente->nombre_completo }}</td>
            <td>{{ $docente->materia_principal }}</td>
            <td>{{ $docente->telefono }}</td>
        </tr>
    @empty
        <tr>
            {{-- Colspan de 4 columnas (originalmente 5 con Acciones) --}}
            <td colspan="4" class="text-center" style="padding: 20px; color: #888;">
                No se encontraron docentes para generar el reporte.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

</body>
</html>
