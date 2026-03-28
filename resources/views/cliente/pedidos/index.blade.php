@extends('layouts.panel')

@section('title', 'Mis Compras - Tulipanes')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-10">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Mis Compras</h2>
        <p class="text-gray-500 mt-1">Revisa el historial de tus pedidos y descarga tus facturas.</p>
    </div>

    <div class="space-y-6">
        @forelse($pedidos as $pedido)
            <div class="bg-white p-6 rounded-[2rem] border border-pink-50 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 hover:shadow-md transition-shadow">
                
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-rosa-claro/50 text-rosa-fuerte flex items-center justify-center shrink-0">
                        <i class="fas fa-shopping-bag text-2xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="font-bold text-gray-800 text-lg">Pedido #{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</h3>
                            @if($pedido->estado == 'Entregado')
                                <span class="bg-green-100 text-green-600 text-[10px] px-3 py-1 rounded-full font-black uppercase">Entregado</span>
                            @elseif($pedido->estado == 'Cancelado')
                                <span class="bg-red-100 text-red-600 text-[10px] px-3 py-1 rounded-full font-black uppercase">Cancelado</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-600 text-[10px] px-3 py-1 rounded-full font-black uppercase">{{ $pedido->estado }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500">
                            <i class="far fa-calendar-alt mr-1"></i> 
                            {{ \Carbon\Carbon::parse($pedido->fecha)->format('d \d\e M, Y h:i A') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-credit-card mr-1"></i> Pago con {{ $pedido->metodo_pago }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-col md:items-end gap-3 border-t md:border-t-0 border-pink-50 pt-4 md:pt-0">
                    <p class="text-2xl font-black text-rosa-fuerte">${{ number_format($pedido->total_pago, 2) }}</p>
                    <!-- Aquí está el botón que te llevará a la factura real -->
                    <a href="{{ route('cliente.pedidos.factura', $pedido->id) }}" target="_blank" class="text-xs font-bold text-gray-400 hover:text-rosa-fuerte transition-colors flex items-center gap-2 border border-gray-200 hover:border-rosa-fuerte px-5 py-2.5 rounded-full">
                        <i class="fas fa-file-pdf text-lg"></i> Ver Factura
                    </a>
                </div>

            </div>
        @empty
            <div class="py-20 text-center bg-white rounded-[3rem] border border-dashed border-pink-200">
                <div class="w-20 h-20 bg-fondo-suave rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-receipt text-3xl text-rosa-fuerte/30"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-600">Aún no tienes compras</h3>
                <p class="text-gray-400 mb-6">¿Qué esperas para probar nuestras delicias?</p>
                <a href="{{ route('cliente.catalogo.index') }}" class="inline-flex bg-rosa-fuerte text-white px-8 py-3 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all">
                    Ir al Catálogo
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection