@extends('cpanel.plantilla')
@section('title', 'Crear Materia')
@section('content')
    <section class="content-section active">
        <div class="module-card">
            <h2>➕ Nueva Materia</h2>
            <form action="{{ route('materias.store') }}" method="POST">
                @csrf
                @include('cpanel.materia.form')
            </form>
        </div>
    </section>
@endsection
