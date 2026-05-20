@extends('layouts.panel')

@section('title', 'Panel de Administración - Tulipanes')

@section('content')

    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-gray-800">Panel de Administración</h2>
            <p class="text-gray-500 mt-1">Visión general del negocio, métricas en tiempo real y accesos rápidos.</p>
        </div>
        <div class="hidden md:flex gap-3">
            <span class="bg-white border border-pink-100 text-rosa-fuerte px-5 py-2.5 rounded-full text-sm font-bold shadow-sm flex items-center gap-2">
                <i class="fas fa-calendar-check"></i> {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM') }}
            </span>
        </div>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Tarjeta 1: Ingresos -->
        <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-rosa-claro w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-14 h-14 bg-rosa-fuerte text-white rounded-2xl flex items-center justify-center text-2xl shadow-md shadow-pink-200 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <!-- CORRECCIÓN AQUÍ: Título y Variable actualizados -->
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Ingresos del Mes</p>
                    <p class="text-3xl font-serif font-bold text-gray-800">${{ number_format($ingresosMes ?? 0, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Pedidos Pendientes -->
        <a href="{{ route('admin.pedidos.index') }}" class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group block">
            <div class="absolute -right-6 -top-6 bg-yellow-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-14 h-14 bg-yellow-400 text-white rounded-2xl flex items-center justify-center text-2xl shadow-md shadow-yellow-200 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">En Producción</p>
                    <div class="flex items-end gap-2">
                        <p class="text-3xl font-serif font-bold text-gray-800">{{ $pedidosPendientes ?? 0 }}</p>
                        <p class="text-xs text-yellow-500 font-bold mb-1">Pendientes</p>
                    </div>
                </div>
            </div>
        </a>

        <!-- Tarjeta 3: Clientes -->
        <a href="{{ route('admin.clientes.index') ?? '#' }}" class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group block">
            <div class="absolute -right-6 -top-6 bg-blue-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-14 h-14 bg-blue-400 text-white rounded-2xl flex items-center justify-center text-2xl shadow-md shadow-blue-200 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Clientes</p>
                    <div class="flex items-end gap-2">
                        <p class="text-3xl font-serif font-bold text-gray-800">{{ $clientesTotales ?? 0 }}</p>
                        <p class="text-xs text-blue-500 font-bold mb-1">Registrados</p>
                    </div>
                </div>
            </div>
        </a>

        <!-- Tarjeta 4: Top Ventas -->
        <div class="bg-gradient-to-br from-rosa-fuerte to-rosa-hover rounded-[2rem] p-6 shadow-lg shadow-pink-200 hover:-translate-y-1 transition-transform duration-300 text-white relative overflow-hidden flex flex-col justify-between">
            <i class="fas fa-crown text-8xl absolute -right-4 -bottom-4 opacity-10 transform -rotate-12"></i>
            <div class="relative z-10">
                <p class="text-rosa-claro text-xs font-bold uppercase tracking-wider mb-1">Producto Estrella</p>
                <p class="text-xl font-serif font-bold leading-tight line-clamp-2">{{ $productoEstrella->nombre_p ?? 'Sin registros' }}</p>
            </div>
            <div class="relative z-10 mt-4">
                <!-- Enlace al catálogo de ADMIN, bloqueado para vistas de cliente -->
                <a href="{{ route('admin.productos.index') }}" class="inline-flex items-center text-xs font-bold bg-white/20 hover:bg-white/30 backdrop-blur-sm px-3 py-1.5 rounded-full transition-colors">
                    Ver en inventario <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Tabla de Últimos Pedidos (Ocupa 2 columnas) -->
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-sm border border-pink-50 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-pink-50 flex justify-between items-center bg-white">
                <div>
                    <h3 class="font-serif text-2xl font-bold text-gray-800">Órdenes Recientes</h3>
                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-bold">Últimos movimientos</p>
                </div>
                <a href="{{ route('admin.pedidos.index') }}" class="text-rosa-fuerte bg-rosa-claro px-5 py-2.5 rounded-full text-sm font-bold hover:bg-rosa-fuerte hover:text-white transition-colors">
                    Ver todos
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                    <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-4 font-bold rounded-tl-lg">Cliente</th>
                        <th class="px-8 py-4 font-bold">Folio / Fecha</th>
                        <th class="px-8 py-4 font-bold">Total</th>
                        <th class="px-8 py-4 font-bold text-center rounded-tr-lg">Estado</th>
                    </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-pink-50">
                    @forelse($ordenesRecientes as $orden)
                        <tr class="hover:bg-fondo-suave/50 transition-colors group">
                            <td class="px-8 py-5">
                                <span class="font-bold text-gray-700 block">{{ $orden->cliente->persona->nombre ?? 'Cliente Web' }}</span>
                                <span class="text-xs text-gray-400">{{ $orden->cliente->correo ?? '' }}</span>
                            </td>
                            <td class="px-8 py-5">
                                <span class="text-gray-600 font-mono font-bold block">#{{ str_pad($orden->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($orden->fecha)->format('d M Y') }}</span>
                            </td>
                            <td class="px-8 py-5 font-black text-rosa-fuerte">${{ number_format($orden->total_pago, 2) }}</td>
                            <td class="px-8 py-5 text-center">
                                @if(in_array($orden->estado, ['Finalizado', 'Entregado']))
                                    <span class="inline-block bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold border border-green-200">Completado</span>
                                @elseif($orden->estado == 'Pendiente')
                                    <span class="inline-block bg-red-50 text-red-500 px-3 py-1 rounded-full text-xs font-bold border border-red-100">Nuevo</span>
                                @elseif($orden->estado == 'Cancelado')
                                    <span class="inline-block bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-xs font-bold border border-gray-200">Cancelado</span>
                                @else
                                    <span class="inline-block bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200">{{ $orden->estado }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-gray-400">
                                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-receipt text-2xl text-gray-300"></i>
                                </div>
                                <p class="font-bold">No hay pedidos recientes registrados.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Columna Derecha: Accesos Rápidos para el Admin -->
        <div class="space-y-8">
            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2.5rem] p-8 shadow-xl text-white relative overflow-hidden">
                <i class="fas fa-cogs absolute -right-6 -bottom-6 text-7xl text-white opacity-5 transform -rotate-12"></i>
                <h3 class="font-serif text-2xl font-bold mb-6 relative z-10">Herramientas Administrativas</h3>

                <div class="grid grid-cols-2 gap-4 relative z-10">
                    <a href="{{ route('admin.productos.index') }}" class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                        <i class="fas fa-birthday-cake text-2xl text-rosa-claro group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-bold tracking-wide">Productos</span>
                    </a>

                    <a href="{{ route('admin.reportes.index') ?? '#' }}" class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                        <i class="fas fa-chart-line text-2xl text-green-400 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-bold tracking-wide">Reportes</span>
                    </a>

                    <a href="{{ route('admin.empleados.index') ?? '#' }}" class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                        <i class="fas fa-user-tie text-2xl text-blue-400 group-hover:scale-110 transition-transform"></i>
                        <span class="text-xs font-bold tracking-wide">Empleados</span>
                    </a>

                    <a href="{{ route('admin.configuracion.index') ?? '#' }}" class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                        <i class="fas fa-cog text-2xl text-gray-300 group-hover:scale-110 transition-transform rotate-0 group-hover:rotate-90"></i>
                        <span class="text-xs font-bold tracking-wide">Ajustes</span>
                    </a>
                </div>
            </div>

            <!-- Información Importante (Seguridad) -->
            <div class="bg-rosa-claro/30 rounded-[2.5rem] p-8 border border-pink-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-rosa-fuerte rounded-full text-white flex items-center justify-center text-sm shadow-md">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Seguridad Activa</h3>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Estás navegando en modo Súper Administrador. Tienes acceso completo a todas las métricas, control de inventarios y gestión de personal. <strong class="text-rosa-fuerte">Las funciones de compra en el catálogo público se encuentran deshabilitadas para tu rol</strong> con el fin de proteger la integridad del sistema.
                </p>
            </div>
        </div>

    </div>

@endsection
