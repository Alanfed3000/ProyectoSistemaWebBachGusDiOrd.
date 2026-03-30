@extends('cpanel.plantilla')

@section('title', 'Modificar Docente: ' . $docente->nombre_completo)

@section('content')

    <section class="content-section active">

        <div class="module-card">
            <h2>✏️ Modificar Docente</h2>
            <p>Editando la información de: **{{ $docente->nombre_completo }}** (ID: {{ $docente->id }})</p>

            {{-- Manejo de Errores de Validación --}}
            @if ($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 🔑 Formulario de Edición: Apunta a docentes.update con el ID del docente --}}
            <form action="{{ route('docentes.update', $docente->id) }}" method="POST">
                @csrf
                {{-- 🔑 Muy Importante: Se requiere la directiva @method('PUT') para usar el método update --}}
                @method('PUT')

                {{-- ✅ INCLUIMOS EL PARCIAL QUE CONTIENE LOS CAMPOS Y BOTONES --}}
                @include('cpanel.docentes.form', ['docente' => $docente])

            </form>
        </div>
    </section>

@endsection
