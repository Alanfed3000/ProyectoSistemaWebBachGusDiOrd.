@extends('cpanel.plantilla')

@section('title', 'Gestión de Docentes')

@section('content')

    <section class="content-section active" id="seccion-docentes">

        <div class="main-table-container module-card">

            {{-- ✅ BLOQUE DE CONTROLES UNIFICADO --}}
            <div class="table-header-controls" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">

                {{-- Campo de Búsqueda (Único) --}}
                <input type="text" placeholder="Buscar docente por nombre o materia..." style="padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex-grow: 1; max-width: 50%; font-size: 14px; margin-right: 15px;">

                {{-- Contenedor de Botones (Derecha) --}}
                <div style="display: flex; gap: 10px;">

                    {{-- ✅ BOTÓN EXPORTAR --}}
                    <a href="{{ route('docentes.exportar') }}" class="btn btn-info" style="padding: 10px 15px; font-size: 14px; background-color: #17a2b8; color: white; border: none; border-radius: 4px;">
                        ⬇️ Exportar a Excel
                    </a>

                    {{-- Botón CREAR DOCENTE (Único) --}}
                    <button class="btn btn-success" style="padding: 10px 15px; font-size: 14px;" id="open-create-docente-modal">
                        ➕ Crear Docente
                    </button>
                </div>
            </div>

            {{-- ❌ SEGUNDO BLOQUE ELIMINADO: (Aquí estaba el bloque duplicado que causaba los botones dobles) --}}


            <h2>👨‍🏫 Listado y Gestión de Docentes</h2>

            {{-- Muestra el mensaje de éxito después de crear/modificar/eliminar un docente --}}
            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
                    {{ session('success') }}
                </div>
            @endif


            <table class="data-table">
                <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 30%;">Nombre Completo</th>
                    <th style="width: 25%;">Materia Principal</th>
                    <th style="width: 15%;">Teléfono</th>
                    <th style="text-align: center; width: 25%;">Acciones</th>
                </tr>
                </thead>

                <tbody>
                @forelse($docentes as $docente)
                    <tr>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $docente->id }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $docente->nombre_completo }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $docente->materia_principal }}</td>
                        <td style="padding: 10px; border: 1px solid #ddd;">{{ $docente->telefono }}</td>

                        <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">

                            {{-- ✅ BOTÓN MODIFICAR --}}
                            <a href="{{ route('docentes.edit', $docente->id) }}
                            " class="btn btn-modify" style="margin-right: 5px;">Modificar
                            </a>

                            {{-- 💡 BOTÓN ELIMINAR --}}
                            <form action="{{ route('docentes.destroy', $docente->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('¿Estás seguro de que deseas eliminar a {{ $docente->nombre_completo }}?');">
                                    Eliminar
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #888;">No hay docentes registrados aún.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div>
                <br>
                {{-- ✅ CORRECCIÓN DE LA RUTA DE REPORTES: Se cambió el uso de 'url()' a 'route()' --}}
                <a href="{{ route('reportes.pdf') }}" target="_blank" class="btn btn-primary"> Generar reportes</a>
            </div>
        </div>
    </section>

@endsection
