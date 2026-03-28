@extends('layouts.panel')

@section('title', 'Gestión de Pedidos y Reportes - Tulipanes')

@section('content')
<div class="max-w-7xl mx-auto">
    
    <!-- Encabezado y Botones de Reportes -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Control de Ventas</h2>
            <p class="text-gray-500 mt-1">Monitorea los ingresos y descarga reportes financieros.</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <!-- Dropdown Mensual -->
            <div class="relative group">
                <button class="bg-white border border-pink-100 text-gray-700 px-4 py-2.5 rounded-xl font-bold hover:border-rosa-fuerte transition-colors flex items-center gap-2 shadow-sm">
                    <i class="fas fa-calendar-day text-rosa-fuerte"></i> Reporte Mes <i class="fas fa-chevron-down text-xs ml-1"></i>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-pink-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 overflow-hidden">
                    <a href="{{ route('admin.reportes.excel', 'mes') }}" class="block px-4 py-3 text-sm font-bold text-green-600 hover:bg-green-50"><i class="fas fa-file-excel mr-2"></i> Bajar Excel</a>
                    <a target="_blank" href="{{ route('admin.reportes.pdf', 'mes') }}" class="block px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 border-t border-gray-50"><i class="fas fa-file-pdf mr-2"></i> Ver / Bajar PDF</a>
                </div>
            </div>

            <!-- Dropdown Anual -->
            <div class="relative group">
                <button class="bg-gray-800 text-white px-4 py-2.5 rounded-xl font-bold shadow-md hover:bg-gray-900 transition-colors flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-yellow-400"></i> Reporte Anual <i class="fas fa-chevron-down text-xs ml-1"></i>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 overflow-hidden">
                    <a href="{{ route('admin.reportes.excel', 'ano') }}" class="block px-4 py-3 text-sm font-bold text-green-600 hover:bg-green-50"><i class="fas fa-file-excel mr-2"></i> Bajar Excel</a>
                    <a target="_blank" href="{{ route('admin.reportes.pdf', 'ano') }}" class="block px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 border-t border-gray-50"><i class="fas fa-file-pdf mr-2"></i> Ver / Bajar PDF</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjetas Financieras -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-rosa-fuerte to-pink-600 p-6 rounded-3xl shadow-lg text-white">
            <p class="text-xs font-black uppercase tracking-widest opacity-80 mb-1">Ingresos de este mes</p>
            <h3 class="text-3xl font-black">${{ number_format($ingresosMes, 2) }}</h3>
            <p class="text-sm mt-2 opacity-90"><i class="fas fa-chart-line"></i> {{ $totalPedidosMes }} pedidos completados</p>
        </div>
        
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-50 flex flex-col justify-center">
            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Ingresos Anuales ({{ date('Y') }})</p>
            <h3 class="text-3xl font-black text-gray-800">${{ number_format($ingresosAnio, 2) }}</h3>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-2xl">
                <i class="fas fa-boxes"></i>
            </div>
            <div>
                <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Histórico</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $pedidos->count() }} Pedidos</h3>
            </div>
        </div>
    </div>

    <!-- Tabla Maestra de Pedidos -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider border-b border-pink-50">
                        <th class="px-6 py-4 font-bold">Folio</th>
                        <th class="px-6 py-4 font-bold">Cliente</th>
                        <th class="px-6 py-4 font-bold">Repartidor</th>
                        <th class="px-6 py-4 font-bold text-center">Estado</th>
                        <th class="px-6 py-4 font-bold text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-pink-50">
                    @forelse($pedidos as $p)
                    <tr class="hover:bg-fondo-suave/50 transition-colors">
                        <td class="px-6 py-4 font-mono font-bold text-gray-500">#{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 font-bold text-gray-700">{{ $p->cliente->persona->nombre ?? 'Cliente Desconocido' }}</td>
                        <td class="px-6 py-4 text-gray-500">
                            @if($p->repartidor)
                                <span class="bg-gray-100 px-2 py-1 rounded text-xs font-bold"><i class="fas fa-motorcycle text-rosa-fuerte"></i> {{ $p->repartidor->persona->nombre ?? 'Repartidor' }}</span>
                            @else
                                <span class="text-gray-300 italic text-xs">Sin asignar</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if(in_array($p->estado, ['Finalizado', 'Entregado']))
                                <span class="text-green-600 font-bold text-xs bg-green-50 px-3 py-1 rounded-full"><i class="fas fa-check"></i> Pagado</span>
                            @else
                                <span class="text-yellow-600 font-bold text-xs bg-yellow-50 px-3 py-1 rounded-full">{{ $p->estado }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-black text-rosa-fuerte">${{ number_format($p->total_pago, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-10 text-gray-400 font-bold">No hay pedidos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection