@extends('layouts.panel')

@section('title', 'Resumen - Tulipanes')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-gray-800">Resumen del Sistema</h2>
        <p class="text-gray-500 mt-1">Aquí tienes un vistazo rápido a cómo va la pastelería en tiempo real.</p>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Tarjeta 1 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-rosa-claro w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-rosa-fuerte text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-pink-200">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Ingresos de Hoy</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">${{ number_format($ventasHoy, 2) }}</p>
            </div>
        </div>

        <!-- Tarjeta 2 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-yellow-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-yellow-400 text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-yellow-200">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Pedidos Pendientes</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">{{ $pedidosPendientes }}</p>
                <p class="text-xs text-gray-400 font-bold mt-2">En cola de trabajo</p>
            </div>
        </div>

        <!-- Tarjeta 3 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-blue-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-blue-400 text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-blue-200">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Total Clientes</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">{{ $clientesTotales }}</p>
                <p class="text-xs text-blue-500 font-bold mt-2">Registrados en plataforma</p>
            </div>
        </div>

        <!-- Tarjeta 4 -->
        <div class="bg-gradient-to-br from-rosa-fuerte to-rosa-hover rounded-3xl p-6 shadow-lg shadow-pink-200 hover:-translate-y-1 transition-transform duration-300 text-white relative overflow-hidden">
            <i class="fas fa-cake text-8xl absolute -right-4 -bottom-4 opacity-10 transform -rotate-12"></i>
            <div class="relative z-10">
                <h3 class="text-rosa-claro text-sm font-bold uppercase tracking-wider mb-1 mt-4">Top Ventas</h3>
                <p class="text-xl font-serif font-bold leading-tight mb-2">{{ $productoEstrella->nombre_p ?? 'Sin registros' }}</p>
                <p class="text-sm text-white/80 border-t border-white/20 pt-2 mt-2">Producto con mayor rotación</p>
            </div>
        </div>
    </div>

    <!-- Tabla Dinámica de Últimos Pedidos -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden">
        <div class="p-6 border-b border-pink-50 flex justify-between items-center bg-white">
            <h3 class="font-serif text-2xl font-bold text-gray-800">Órdenes Recientes</h3>
            <a href="{{ route('admin.pedidos.index') }}" class="text-rosa-fuerte bg-rosa-claro px-4 py-2 rounded-full text-sm font-bold hover:bg-rosa-fuerte hover:text-white transition-colors">
                Ver todos
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Cliente</th>
                    <th class="px-6 py-4 font-bold">Folio</th>
                    <th class="px-6 py-4 font-bold">Fecha</th>
                    <th class="px-6 py-4 font-bold">Total</th>
                    <th class="px-6 py-4 font-bold rounded-tr-lg">Estado</th>
                </tr>
                </thead>
                <tbody class="text-sm divide-y divide-pink-50">
                @forelse($ordenesRecientes as $orden)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group">
                        <td class="px-6 py-4 font-bold text-gray-700">{{ $orden->cliente->persona->nombre ?? 'Cliente Web' }}</td>
                        <td class="px-6 py-4 text-gray-500 font-mono">#{{ str_pad($orden->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($orden->fecha)->format('d M Y') }}</td>
                        <td class="px-6 py-4 font-bold text-rosa-fuerte">${{ number_format($orden->total_pago, 2) }}</td>
                        <td class="px-6 py-4">
                            @if(in_array($orden->estado, ['Finalizado', 'Entregado']))
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Completado</span>
                            @elseif($orden->estado == 'Pendiente')
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold">Pendiente</span>
                            @else
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">{{ $orden->estado }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400 font-bold">No hay pedidos recientes.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
