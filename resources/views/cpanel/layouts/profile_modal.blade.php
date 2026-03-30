<div id="profile-modal" class="modal">
    <div class="modal-content">
        <h2>✏️ Editar Perfil de Usuario</h2>
        <form>
            <div class="form-group"><label for="profile-name">Nombre Completo:</label><input type="text" id="profile-name" value="Nombre del Usuario" required></div>
            <div class="form-group"><label for="profile-email">Correo Electrónico:</label><input type="email" id="profile-email" value="usuario@ejemplo.com" required></div>
            <div class="form-group"><label for="profile-matricula">Matrícula/ID:</label><input type="text" id="profile-matricula" value="GDO20251234" disabled></div>
            <div class="form-group"><label for="profile-password">Cambiar Contraseña:</label><input type="password" id="profile-password" placeholder="Ingresa nueva contraseña (opcional)"></div>
            <div class="form-group"><label for="profile-phone">Teléfono de Contacto:</label><input type="text" id="profile-phone" value="(55) 1234-5678"></div>

            <div class="modal-actions">
                <button type="button" class="btn btn-cancel" id="close-profile-modal">Cerrar</button>
                <button type="submit" class="btn btn-save">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>
