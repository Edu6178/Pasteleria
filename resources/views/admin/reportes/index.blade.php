@extends('layouts.panel')

@section('title', 'Reportes Avanzados - Tulipanes')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Encabezado y Botones -->
        <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <h2 class="font-serif text-3xl font-bold text-gray-800">Análisis de Negocio</h2>
                <p class="text-gray-500 mt-1">Visualiza el rendimiento de tus ventas y productos estratégicos.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.reportes.excel', 'mes') }}" class="bg-green-50 text-green-600 px-5 py-2.5 rounded-xl font-bold hover:bg-green-100 transition-all flex items-center gap-2 border border-green-200 shadow-sm">
                    <i class="fas fa-file-excel"></i> Exportar Datos
                </a>
                <a target="_blank" href="{{ route('admin.reportes.pdf', 'mes') }}" class="bg-red-50 text-red-500 px-5 py-2.5 rounded-xl font-bold hover:bg-red-100 transition-all flex items-center gap-2 border border-red-200 shadow-sm">
                    <i class="fas fa-file-pdf"></i> Ver PDF
                </a>
            </div>
        </div>

        <!-- Tarjetas de Resumen Financiero -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Ingresos -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-rosa-claro/30 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 relative z-10">Ingresos del Mes</p>
                <h3 class="text-3xl font-black text-rosa-fuerte relative z-10">${{ number_format($ingresosMes, 2) }}</h3>
                <p class="text-xs text-gray-400 mt-2 relative z-10"><i class="fas fa-arrow-up text-green-500"></i> Actualizado hoy</p>
            </div>

            <!-- Ventas -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 relative z-10">Ventas Realizadas</p>
                <h3 class="text-3xl font-black text-gray-800 relative z-10">{{ $totalPedidosMes }}</h3>
                <p class="text-xs text-gray-400 mt-2 relative z-10">Pedidos completados este mes</p>
            </div>

            <!-- Ticket Promedio -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-pink-50 relative overflow-hidden group hover:shadow-md transition-all">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-yellow-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 relative z-10">Ticket Promedio</p>
                <h3 class="text-3xl font-black text-gray-800 relative z-10">${{ number_format($ticketPromedio, 2) }}</h3>
                <p class="text-xs text-gray-400 mt-2 relative z-10">Por cada compra este mes</p>
            </div>
        </div>

        <!-- Sección de Gráficas Principales -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <!-- Gráfica de Líneas (Crecimiento) -->
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50">
                <h4 class="font-bold text-gray-700 mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-rosa-fuerte"></i> Crecimiento Mensual
                </h4>
                <div class="h-72 w-full relative">
                    @if(empty($datosMeses) || count($datosMeses) == 0)
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400 font-bold">No hay ventas registradas aún.</div>
                    @endif
                    <canvas id="graficaVentas"></canvas>
                </div>
            </div>

            <!-- Gráfica de Barras (Productos) -->
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50">
                <h4 class="font-bold text-gray-700 mb-6 flex items-center gap-2">
                    <i class="fas fa-crown text-yellow-500"></i> Inventario de Alta Rotación
                </h4>
                <div class="h-72 w-full relative">
                    @if($topProductos->isEmpty())
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400 font-bold">No hay productos en el catálogo.</div>
                    @endif
                    <canvas id="graficaProductos"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfica Secundaria y Tabla -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Dona (Métodos de Pago) -->
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50 lg:col-span-1">
                <h4 class="font-bold text-gray-700 mb-6">Preferencia de Pago</h4>
                <div class="h-60 flex items-center justify-center relative">
                    @if($pagos->isEmpty())
                        <div class="absolute inset-0 flex items-center justify-center text-gray-400 font-bold text-sm text-center px-4">Sin transacciones registradas.</div>
                    @endif
                    <canvas id="graficaPagos"></canvas>
                </div>
            </div>

            <!-- Tabla (Catálogo Estratégico) -->
            <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-pink-50 lg:col-span-2">
                <h4 class="font-bold text-gray-700 mb-6">Catálogo Estratégico (Menor Stock)</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                        <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-pink-50">
                            <th class="pb-4">Producto</th>
                            <th class="pb-4 text-center">Stock Actual</th>
                            <th class="pb-4 text-right">Precio Base</th>
                        </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-pink-50/50">
                        @forelse($topProductos as $tp)
                            <tr class="hover:bg-fondo-suave/50 transition-colors">
                                <td class="py-4 font-bold text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg overflow-hidden bg-gray-50 border border-gray-100 flex items-center justify-center shrink-0">
                                            @if($tp->foto)
                                                <img src="{{ asset('storage/' . $tp->foto) }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fas fa-cake text-gray-300 text-xs"></i>
                                            @endif
                                        </div>
                                        <span>{{ $tp->nombre_p }}</span>
                                    </div>
                                </td>
                                <td class="py-4 text-center">
                                    @if($tp->stock > 5)
                                        <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">{{ $tp->stock }} pzas</span>
                                    @elseif($tp->stock > 0)
                                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200">{{ $tp->stock }} pzas</span>
                                    @else
                                        <span class="bg-red-50 text-red-500 px-3 py-1 rounded-full text-xs font-bold border border-red-100">Agotado</span>
                                    @endif
                                </td>
                                <td class="py-4 text-right font-black text-rosa-fuerte">${{ number_format($tp->precio, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-400 font-bold">No hay datos para mostrar.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Incluimos Chart.js vía CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // -------------------------------------------------------------
        // CONFIGURACIÓN GLOBAL DE GRÁFICAS
        // -------------------------------------------------------------
        Chart.defaults.font.family = 'Lato, sans-serif';
        Chart.defaults.color = '#9ca3af';

        // -------------------------------------------------------------
        // 1. GRÁFICA DE LÍNEAS: VENTAS MENSUALES
        // -------------------------------------------------------------
        const labelsVentas = {!! json_encode($labelsMeses ?? []) !!};
        const datosVentas = {!! json_encode($datosMeses ?? []) !!};

        if (datosVentas.length > 0) {
            new Chart(document.getElementById('graficaVentas'), {
                type: 'line',
                data: {
                    labels: labelsVentas,
                    datasets: [{
                        label: 'Ingresos ($)',
                        data: datosVentas,
                        borderColor: '#E1007E',
                        backgroundColor: 'rgba(225, 0, 126, 0.1)',
                        fill: true,
                        tension: 0.4, // Curva suave
                        borderWidth: 4,
                        pointRadius: 6,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#E1007E',
                        pointBorderWidth: 3,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' $' + context.parsed.y.toLocaleString('es-MX', {minimumFractionDigits: 2});
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#fdf2f8' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // -------------------------------------------------------------
        // 2. GRÁFICA DE BARRAS: PRODUCTOS (STOCK)
        // -------------------------------------------------------------
        const labelsProductos = {!! json_encode(isset($topProductos) ? $topProductos->pluck('nombre_p') : []) !!};
        const datosProductos = {!! json_encode(isset($topProductos) ? $topProductos->pluck('stock') : []) !!};

        if (datosProductos.length > 0) {
            new Chart(document.getElementById('graficaProductos'), {
                type: 'bar',
                data: {
                    labels: labelsProductos,
                    datasets: [{
                        label: 'Unidades en Stock',
                        data: datosProductos,
                        backgroundColor: ['#FDE2EF', '#fbcfe8', '#f9a8d4', '#f472b6', '#E1007E'],
                        borderRadius: 15,
                        borderSkipped: false,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#fdf2f8' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // -------------------------------------------------------------
        // 3. GRÁFICA DE DONA: MÉTODOS DE PAGO
        // -------------------------------------------------------------
        const labelsPagos = {!! json_encode(isset($pagos) ? $pagos->pluck('metodo_pago') : []) !!};
        const datosPagos = {!! json_encode(isset($pagos) ? $pagos->pluck('conteo') : []) !!};

        if (datosPagos.length > 0) {
            new Chart(document.getElementById('graficaPagos'), {
                type: 'doughnut',
                data: {
                    labels: labelsPagos,
                    datasets: [{
                        data: datosPagos,
                        backgroundColor: ['#E1007E', '#4b5563', '#fbcfe8'],
                        borderWidth: 0,
                        cutout: '75%', // Grosor de la dona
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 20, font: { weight: 'bold' } }
                        }
                    }
                }
            });
        }
    </script>
@endsection
