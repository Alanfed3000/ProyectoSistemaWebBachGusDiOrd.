@extends('cpanel.plantilla')
@section('title', 'Editar Materia')
@section('content')
    <section class="content-section active">
        <div class="module-card">
            <h2>✏️ Modificar Materia: {{ $materia->nombre_materia }}</h2>
            <form action="{{ route('materias.update', $materia->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('cpanel.materia.form', ['materia' => $materia])
            </form>
        </div>
    </section>
@endsection
