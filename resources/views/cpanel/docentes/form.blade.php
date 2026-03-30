
{{-- Campo Nombre Completo --}}
<div style="margin-bottom: 15px;">
    <label for="nombre_completo" style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre Completo:</label>
    <input type="text"
           id="nombre_completo"
           name="nombre_completo"
           {{-- Usamos $docente para precargar, $docente puede ser null en la vista 'create' si la manejas --}}
           value="{{ old('nombre_completo', $docente->nombre_completo ?? '') }}"
           required
           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
</div>

{{-- Campo Materia Principal --}}
<div style="margin-bottom: 15px;">
    <label for="materia_principal" style="display: block; margin-bottom: 5px; font-weight: bold;">Materia Principal:</label>
    <input type="text"
           id="materia_principal"
           name="materia_principal"
           value="{{ old('materia_principal', $docente->materia_principal ?? '') }}"
           required
           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
</div>

{{-- Campo Teléfono --}}
<div style="margin-bottom: 20px;">
    <label for="telefono" style="display: block; margin-bottom: 5px; font-weight: bold;">Teléfono:</label>
    <input type="text"
           id="telefono"
           name="telefono"
           value="{{ old('telefono', $docente->telefono ?? '') }}"
           style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
</div>

<div style="display: flex; gap: 10px;">
    {{-- Botón de Guardar Cambios --}}
    <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-size: 16px;">
        💾 Guardar Cambios
    </button>

    {{-- Botón de Cancelar/Volver --}}
    <a href="{{ route('docentes.index') }}" class="btn btn-secondary" style="padding: 10px 20px; font-size: 16px; text-decoration: none;">
        ⬅️ Cancelar y Volver
    </a>
</div>
