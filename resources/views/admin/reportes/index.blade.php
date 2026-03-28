@extends('layouts.panel')

@section('title', 'Reportes Avanzados - Tulipanes')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Análisis de Negocio</h2>
            <p class="text-gray-500 mt-1">Visualiza el rendimiento de tus ventas y productos estrella.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.reportes.excel', 'mes') }}" class="bg-green-50 text-green-600 px-5 py-2.5 rounded-xl font-bold hover:bg-green-100 transition-all flex items-center gap-2 border border-green-200">
                <i class="fas fa-file-excel"></i> Exportar Datos
            </a>
        </div>
    </div>

    <!-- Tarjetas de Resumen Rápido -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-rosa-claro/30 rounded-full"></div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Ingresos del Mes</p>
            <h3 class="text-3xl font-black text-rosa-fuerte">${{ number_format($ingresosMes, 2) }}</h3>
            <p class="text-xs text-gray-400 mt-2"><i class="fas fa-arrow-up text-green-500"></i> Actualizado hoy</p>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full"></div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Ventas Realizadas</p>
            <h3 class="text-3xl font-black text-gray-800">{{ $totalPedidosMes }}</h3>
            <p class="text-xs text-gray-400 mt-2">Pedidos completados</p>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-yellow-50 rounded-full"></div>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Ticket Promedio</p>
            <h3 class="text-3xl font-black text-gray-800">${{ number_format($ticketPromedio, 2) }}</h3>
            <p class="text-xs text-gray-400 mt-2">Por cada compra</p>
        </div>
    </div>

    <!-- Sección de Gráficas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        
        <!-- Gráfica de Tendencia de Ventas -->
        <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50">
            <h4 class="font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-chart-line text-rosa-fuerte"></i> Crecimiento Mensual
            </h4>
            <div class="h-72">
                <canvas id="graficaVentas"></canvas>
            </div>
        </div>

        <!-- Gráfica de Productos Estrella -->
        <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50">
            <h4 class="font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-crown text-yellow-500"></i> Top 5 Pasteles más vendidos
            </h4>
            <div class="h-72">
                <canvas id="graficaProductos"></canvas>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Gráfica de Métodos de Pago -->
        <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50 lg:col-span-1">
            <h4 class="font-bold text-gray-700 mb-6">Preferencia de Pago</h4>
            <div class="h-60 flex items-center justify-center">
                <canvas id="graficaPagos"></canvas>
            </div>
        </div>

        <!-- Tabla de Rendimiento Detallado -->
        <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50 lg:col-span-2">
            <h4 class="font-bold text-gray-700 mb-6">Desglose de Ingresos</h4>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-pink-50">
                        <th class="pb-4">Producto</th>
                        <th class="pb-4 text-center">Unidades</th>
                        <th class="pb-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($topProductos as $tp)
                    <tr class="border-b border-pink-50/50">
                        <td class="py-4 font-bold text-gray-600">{{ $tp->nombre_p }}</td>
                        <td class="py-4 text-center text-gray-500">{{ $tp->total_vendido }}</td>
                        <td class="py-4 text-right font-black text-rosa-fuerte">${{ number_format($tp->total_vendido * 200, 2) }}</td> <!-- Estimado -->
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Incluimos Chart.js vía CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Configuración General
    Chart.defaults.font.family = 'Lato, sans-serif';
    Chart.defaults.color = '#9ca3af';

    // 1. Gráfica de Ventas
    new Chart(document.getElementById('graficaVentas'), {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'], // Se puede hacer dinámico con PHP
            datasets: [{
                label: 'Ingresos ($)',
                data: [1200, 1900, 3000, 2500, 4200, {{ $ingresosMes }}],
                borderColor: '#E1007E',
                backgroundColor: 'rgba(225, 0, 126, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 4,
                pointRadius: 6,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#E1007E',
                pointBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Gráfica de Productos
    new Chart(document.getElementById('graficaProductos'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($topProductos->pluck('nombre_p')) !!},
            datasets: [{
                data: {!! json_encode($topProductos->pluck('total_vendido')) !!},
                backgroundColor: ['#FDE2EF', '#fbcfe8', '#f9a8d4', '#f472b6', '#E1007E'],
                borderRadius: 15,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { display: false },
                x: { grid: { display: false } }
            }
        }
    });

    // 3. Gráfica de Pagos
    new Chart(document.getElementById('graficaPagos'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($pagos->pluck('metodo_pago')) !!},
            datasets: [{
                data: {!! json_encode($pagos->pluck('conteo')) !!},
                backgroundColor: ['#E1007E', '#4b5563'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
</script>
@endsection