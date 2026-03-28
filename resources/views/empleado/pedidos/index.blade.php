@extends('layouts.panel')

@section('title', 'Pedidos a Preparar - Tulipanes')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="font-serif text-3xl font-bold text-gray-800">Cola de Preparación</h2>
        <p class="text-gray-500 mt-1">Atiende los pedidos pendientes para mandarlos a reparto.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm border border-green-200">
        <i class="fas fa-check-circle text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-6xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-4 font-bold rounded-tl-lg">Folio / Fecha</th>
                <th class="px-6 py-4 font-bold">Cliente</th>
                <th class="px-6 py-4 font-bold text-center">Estado Actual</th>
                <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Acción a tomar</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-pink-50">
            @forelse($pedidos as $pedido)
                <tr class="hover:bg-fondo-suave/50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-black text-gray-700 text-lg">#{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-gray-400"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y') }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-gray-600">{{ $pedido->cliente->persona->nombre ?? 'Cliente Web' }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($pedido->estado == 'Pendiente')
                            <span class="bg-red-50 text-red-500 px-3 py-1 rounded-full text-xs font-bold border border-red-100"><i class="fas fa-clock mr-1"></i> Recién llegado</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200"><i class="fas fa-blender mr-1"></i> Preparando...</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 flex justify-center gap-2">
                        @if($pedido->estado == 'Pendiente')
                            <form action="{{ route('empleado.pedidos.estado', $pedido->id) }}" method="POST">
                                @csrf <input type="hidden" name="nuevo_estado" value="Preparando">
                                <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-900 px-4 py-2 rounded-xl font-bold shadow-sm transition-colors"><i class="fas fa-fire-burner"></i> Comenzar</button>
                            </form>
                        @else
                            <form action="{{ route('empleado.pedidos.estado', $pedido->id) }}" method="POST">
                                @csrf <input type="hidden" name="nuevo_estado" value="Listo para envío">
                                <button type="submit" class="bg-green-400 hover:bg-green-500 text-green-900 px-4 py-2 rounded-xl font-bold shadow-sm transition-colors"><i class="fas fa-box-check"></i> Terminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400 font-bold">No hay pedidos pendientes. ¡Buen trabajo!</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection