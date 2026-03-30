{{-- Campo: Nombre Materia --}}
<div class="form-group" style="margin-bottom: 15px;">
    <label for="nombre_materia" style="font-weight: bold;">Nombre de la Materia:</label>
    <input type="text" id="nombre_materia" name="nombre_materia"
           value="{{ old('nombre_materia', $materia->nombre_materia ?? '') }}"
           class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc;">
</div>

{{-- Campo: Código --}}
<div class="form-group" style="margin-bottom: 15px;">
    <label for="codigo" style="font-weight: bold;">Código:</label>
    <input type="text" id="codigo" name="codigo"
           value="{{ old('codigo', $materia->codigo ?? '') }}"
           class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc;">
</div>

{{-- Campo: Créditos --}}
<div class="form-group" style="margin-bottom: 20px;">
    <label for="creditos" style="font-weight: bold;">Créditos:</label>
    <input type="number" id="creditos" name="creditos"
           value="{{ old('creditos', $materia->creditos ?? '') }}"
           class="form-control" required style="width: 100%; padding: 10px; border: 1px solid #ccc;">
</div>

<div style="display: flex; gap: 10px; margin-top: 20px;">
    <button type="submit" class="btn btn-primary">💾 Guardar</button>
    <a href="{{ route('materias.index') }}" class="btn btn-secondary" style="text-decoration: none; padding: 10px; background: #6c757d; color: white; border-radius: 4px;">⬅️ Cancelar</a>
</div>
