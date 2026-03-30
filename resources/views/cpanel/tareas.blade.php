@extends('plantilla')

@section('title', 'Mis Tareas Pendientes')

@section('content')

    <section class="content-section active" id="seccion-tareas">

        <div class="module-card">
            <h2>📝 Tareas y Entregas Pendientes</h2>
            <p>Revisa la lista de todas las tareas asignadas y sus fechas límite.</p>
        </div>

        <div class="module-card">
            <h3>Próximas Entregas (Esta Semana)</h3>
            <ul style="list-style-type: disc; padding-left: 20px;">
                <li style="margin-bottom: 10px;">**Tarea 3 de Cálculo:** <span style="font-weight: 600; color: red;">Vence el Viernes.</span></li>
                <li style="margin-bottom: 10px;">**Ensayo de Historia:** Vence el Sábado.</li>
            </ul>
        </div>

        <div class="module-card">
            <h3>Historial de Entregas</h3>
            <p>Revisa las calificaciones de tus tareas ya entregadas.</p>
        </div>

    </section>

@endsection
