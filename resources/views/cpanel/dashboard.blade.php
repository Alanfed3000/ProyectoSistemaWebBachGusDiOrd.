@extends('cpanel.plantilla')

@section('title', 'Dashboard - Resumen')

@section('content')

    <section class="content-section active">
        <h1>Dashboard del Bachillerato 📊</h1>
        <p>Vista general y estadísticas clave del sistema.</p>

        <div class="module-card" style="padding: 20px;">
            <h3>Docentes por Especialidad</h3>
            <p>La gráfica de barras muestra la cantidad de docentes asignados a cada materia principal.</p>

            {{-- Contenedor donde se renderizará la gráfica (usamos un canvas) --}}
            <div style="max-width: 900px; margin: 20px auto;">
                <canvas id="docentesChart"></canvas>
            </div>
        </div>

    </section>

    @push('scripts')
        <script>
            // 1. Convertir datos de PHP a JavaScript de forma segura
            const materias = @json($materias);
            const conteos = @json($conteos);

            // 2. Definir los colores para las barras
            const colors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d', '#17a2b8', '#fd7e14', '#e83e8c'];

            // Función para obtener un color por materia (cicla si hay más de 8)
            const backgroundColors = conteos.map((_, index) => colors[index % colors.length]);

            // 3. Obtener el contexto del canvas
            const ctx = document.getElementById('docentesChart').getContext('2d');

            // 4. Configurar y crear la gráfica de barras
            new Chart(ctx, {
                type: 'bar', // Tipo de gráfica: Barra
                data: {
                    labels: materias, // Etiquetas: Materias (eje X)
                    datasets: [{
                        label: 'Cantidad de Docentes',
                        data: conteos, // Valores: Conteos (eje Y)
                        backgroundColor: backgroundColors,
                        borderColor: backgroundColors.map(c => c.replace('1.0', '1')), // Colores sólidos para bordes
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Distribución de Docentes por Materia Principal',
                            font: { size: 18 }
                        },
                        legend: {
                            display: false // No es necesaria la leyenda para un solo dataset
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Total de Docentes'
                            },
                            ticks: {
                                precision: 0 // Asegura que los ticks sean números enteros
                            }
                        }
                    }
                }
            });
        </script>
    @endpush


@endsection
