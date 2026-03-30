<nav class="sidebar" id="sidebar">
    <header class="sidebar-header">
        <div class="logo-text">BACHILLERATO<br>GUSTAVO DÍAZ ORDAZ</div>
    </header>
    <ul class="nav-links">
        <li><a href="{{ route('dashboard') }}" class="nav-link-item" data-target="seccion-dashboard">Dashboard</a></li>

        {{-- Usamos route() --}}
        <li><a href="{{ route('contenidos') }}" class="nav-link-item active" data-target="seccion-contenidos">Contenidos</a></li>
        <li><a href="{{ route('docentes.index') }}" class="nav-link-item" data-target="seccion-docentes">Docentes</a></li>
        <li><a href="{{ route('alumnos') }}" class="nav-link-item" data-target="seccion-alumnos">Alumnos</a></li>
        <li><a href="{{ route('materias.index') }}" class="nav-link-item" data-target="seccion-materias">Materias</a></li>
        <li><a href="{{ route('foros') }}" class="nav-link-item" data-target="seccion-foros">Foros</a></li>
        <li><a href="{{ route('horario') }}" class="nav-link-item" data-target="seccion-horario">Horario</a></li>
        <li><a href="{{ route('tareas') }}" class="nav-link-item" data-target="seccion-tareas">Tareas</a></li>
    </ul>
    <footer class="sidebar-footer">
        <div class="info-icon">i</div>
    </footer>
</nav>
