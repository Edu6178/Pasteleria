@extends('layouts.panel')

@section('title', 'Mi Producción Mensual - Tulipanes')

@section('content')
    <div class="mb-8 flex justify-between items-end">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Mi Producción</h2>
            <p class="text-gray-500 mt-1">Historial de pedidos atendidos durante este mes.</p>
        </div>
        
        <!-- Botón simulado para Exportar -->
        <button class="bg-green-50 text-green-600 border border-green-200 px-4 py-2 rounded-xl font-bold hover:bg-green-100 transition-colors flex items-center gap-2 shadow-sm">
            <i class="fas fa-file-excel"></i> Exportar a Excel
        </button>
    </div>

    <!-- Tarjetas de Resumen -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center text-xl">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Mes Actual</p>
                <p class="text-xl font-black text-gray-700">{{ now()->translatedFormat('F Y') }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-xl">
                <i class="fas fa-spinner"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">En Proceso</p>
                <p class="text-xl font-black text-gray-700">{{ $registros->where('estado', 'En Proceso')->count() }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-50 text-green-500 flex items-center justify-center text-xl">
                <i class="fas fa-check-double"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Finalizados</p>
                <p class="text-xl font-black text-gray-700">{{ $registros->where('estado', 'Finalizado')->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Tabla tipo Excel -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-5xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider border-b border-pink-50">
                        <th class="px-6 py-4 font-bold border-r border-pink-50 w-24 text-center">Folio</th>
                        <th class="px-6 py-4 font-bold border-r border-pink-50">Descripción del Pedido</th>
                        <th class="px-6 py-4 font-bold border-r border-pink-50 text-center">Estado</th>
                        <th class="px-6 py-4 font-bold text-center">Fecha y Hora</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-pink-50">
                    @forelse($registros as $item)
                        <tr class="hover:bg-fondo-suave/50 transition-colors">
                            <td class="px-6 py-3 font-mono text-gray-400 border-r border-pink-50 text-center">
                                #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-3 font-medium text-gray-700 border-r border-pink-50">
                                {{ $item->nombre_pastel }}
                            </td>
                            <td class="px-6 py-3 border-r border-pink-50 text-center">
                                @if($item->estado == 'Finalizado')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold border border-green-200 uppercase tracking-wide">
                                        <i class="fas fa-check mr-1"></i> Finalizado
                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-[10px] font-bold border border-yellow-200 uppercase tracking-wide">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> En Proceso
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-500 text-center">
                                {{ \Carbon\Carbon::parse($item->fecha_atendido)->format('d/m/Y h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                <i class="fas fa-inbox text-4xl mb-3 text-pink-200"></i>
                                <p class="font-bold text-gray-500">Aún no hay registros este mes.</p>
                                <p class="text-xs mt-1">Cuando comiences a atender pedidos, aparecerán aquí.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection