<div id="create-docente-modal" class="modal">
    <div class="modal-content">
        <h2>➕ Registrar Nuevo Docente</h2>

        {{-- Asegúrate de que la ruta 'docentes.store' esté definida en web.php --}}
        <form action="{{ route('docentes.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="docente-id">ID Docente:</label>
                <input type="text" id="docente-id" name="id" value="20" disabled>
            </div>

            <div class="form-group">
                <label for="docente-nombre">Nombre Completo:</label>
                <input type="text" id="docente-nombre" name="nombre" placeholder="Ej: Alma Rosa Pérez" required>
            </div>

            <div class="form-group">
                <label for="docente-empresa">Institución/Área:</label>
                <input type="text" id="docente-empresa" name="empresa" placeholder="Ej: Departamento de Matemáticas" required>
            </div>

            <div class="form-group">
                <label for="docente-telefono">Teléfono:</label>
                <input type="tel" id="docente-telefono" name="telefono" placeholder="(55) 1234-5678">
            </div>

            <div class="modal-actions" style="justify-content: center;">
                {{-- ID para cerrar el modal desde JavaScript --}}
                <button type="button" class="btn btn-cancel" id="close-create-docente-modal">Cancelar</button>
                {{-- Botón de envío del formulario --}}
                <button type="submit" class="btn btn-primary">Aceptar</button>
            </div>
        </form>
    </div>
</div>

