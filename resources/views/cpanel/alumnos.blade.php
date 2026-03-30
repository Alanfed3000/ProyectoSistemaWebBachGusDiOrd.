@extends('cpanel.plantilla')

@section('title', 'Área de Alumnos')

@section('content')

    <section class="content-section active" id="seccion-alumnos">

        <div class="module-card">
            <h2>🎓 Área de Alumnos y Expediente</h2>
            <p>Accede a tu historial académico, consulta tus calificaciones y gestiona trámites administrativos.</p>
        </div>

        <div class="module-card">
            <h3>Mis Calificaciones Recientes</h3>
            <p>Consulta el reporte de notas final del último semestre:</p>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Materia</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Calificación</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Docente</th>
                </tr>
                </thead>
                <tbody>
                <tr><td style="padding: 10px; border: 1px solid #ddd;">Física I</td><td style="padding: 10px; border: 1px solid #ddd; text-align: center;">9.5</td><td style="padding: 10px; border: 1px solid #ddd;">Prof. Martínez</td></tr>
                <tr><td style="padding: 10px; border: 1px solid #ddd;">Química II</td><td style="padding: 10px; border: 1px solid #ddd; text-align: center;">8.9</td><td style="padding: 10px; border: 1px solid #ddd;">Prof. Gómez</td></tr>
                </tbody>
            </table>
        </div>

        <div class="module-card">
            <h3>Trámites Disponibles</h3>
            <ul>
                <li>Solicitud de Certificado de Estudios.</li>
                <li>Baja Temporal de Materia.</li>
            </ul>
        </div>

    </section>

@endsection
