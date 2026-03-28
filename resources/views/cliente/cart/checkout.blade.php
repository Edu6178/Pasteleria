@extends('layouts.panel')

@section('title', 'Finalizar Pedido - Tulipanes')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-10 flex items-center gap-4">
        <a href="{{ route('cliente.carrito') }}" class="w-10 h-10 rounded-full bg-white border border-pink-50 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte transition-colors">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="font-serif text-3xl font-bold text-gray-800">Finalizar Compra</h2>
    </div>

    <form action="{{ route('cliente.pedidos.store') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Izquierda: Datos de Entrega y Pago -->
            <div class="flex-1 space-y-8">
                <!-- 1. Dirección -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-pink-50 shadow-sm">
                    <h3 class="font-bold text-gray-800 text-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-rosa-fuerte"></i> 1. ¿A dónde lo enviamos?
                    </h3>
                    
                    @if($direcciones->isEmpty())
                        <!-- Diseño si NO hay direcciones -->
                        <div class="bg-fondo-suave border-2 border-dashed border-pink-200 rounded-3xl p-8 text-center">
                            <i class="fas fa-home text-5xl text-gray-300 mb-4"></i>
                            <h4 class="font-bold text-gray-700 text-lg mb-2">No has proporcionado ninguna dirección</h4>
                            <p class="text-sm text-gray-500 mb-6 px-4">Para poder entregarte tus delicias, necesitamos saber a dónde ir. ¿Deseas agregar tu domicilio ahora?</p>
                            <a href="{{ route('cliente.direcciones') }}" class="inline-flex items-center gap-2 bg-rosa-fuerte text-white px-8 py-3 rounded-2xl font-bold shadow-md shadow-pink-100 hover:bg-rosa-hover transition-all">
                                <i class="fas fa-plus"></i> Agregar Dirección
                            </a>
                        </div>
                    @else
                        <!-- Diseño si SÍ hay direcciones -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($direcciones as $dir)
                            <label class="cursor-pointer group">
                                <input type="radio" name="direccion_id" value="{{ $dir->id }}" {{ $dir->es_principal ? 'checked' : ($loop->first ? 'checked' : '') }} class="hidden peer">
                                <div class="p-5 rounded-2xl border-2 border-pink-50 peer-checked:border-rosa-fuerte peer-checked:bg-rosa-claro/20 transition-all">
                                    <p class="font-bold text-gray-700 text-sm uppercase">{{ $dir->nombre_identificador }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $dir->calle }} #{{ $dir->numero_ext }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 2. Método de Pago -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-pink-50 shadow-sm">
                    <h3 class="font-bold text-gray-800 text-xl mb-6 flex items-center gap-3">
                        <i class="fas fa-credit-card text-rosa-fuerte"></i> 2. Método de Pago
                    </h3>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="metodo_pago" value="Tarjeta" checked class="hidden peer">
                            <div class="p-6 rounded-2xl border-2 border-pink-50 peer-checked:border-rosa-fuerte peer-checked:bg-rosa-claro/20 text-center transition-all">
                                <i class="fas fa-credit-card text-2xl mb-2 text-gray-400 peer-checked:text-rosa-fuerte"></i>
                                <p class="font-bold text-xs uppercase text-gray-600">Tarjeta</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="metodo_pago" value="Efectivo" class="hidden peer">
                            <div class="p-6 rounded-2xl border-2 border-pink-50 peer-checked:border-rosa-fuerte peer-checked:bg-rosa-claro/20 text-center transition-all">
                                <i class="fas fa-money-bill-wave text-2xl mb-2 text-gray-400 peer-checked:text-rosa-fuerte"></i>
                                <p class="font-bold text-xs uppercase text-gray-600">Efectivo</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Derecha: Resumen y Confirmar -->
            <div class="w-full lg:w-96">
                <div class="bg-white p-8 rounded-[2.5rem] border border-pink-50 shadow-xl sticky top-8">
                    <h3 class="font-serif text-2xl font-bold text-gray-800 mb-6">Tu Orden</h3>
                    <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 no-scrollbar">
                        @foreach($items as $item)
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500">{{ $item->cantidad }}x {{ $item->producto->nombre_p }}</span>
                            <span class="font-bold text-gray-700">${{ number_format($item->producto->precio * $item->cantidad, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="border-t border-pink-50 pt-6 mb-8">
                        <div class="flex justify-between items-end">
                            <span class="font-bold text-gray-800">Total a pagar</span>
                            <span class="text-3xl font-black text-rosa-fuerte">${{ number_format($items->sum(fn($i) => $i->producto->precio * $i->cantidad), 2) }}</span>
                        </div>
                    </div>
                    
                    <!-- Botón Inteligente: Se bloquea si no hay direcciones -->
                    <button type="submit" 
                        class="w-full py-5 rounded-2xl font-bold text-lg transition-all {{ $direcciones->isEmpty() ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-rosa-fuerte text-white shadow-lg shadow-pink-100 hover:bg-rosa-hover' }}" 
                        {{ $direcciones->isEmpty() ? 'disabled' : '' }}>
                        Confirmar y Pagar
                    </button>
                    
                    @if($direcciones->isEmpty())
                        <p class="text-[11px] text-red-500 text-center uppercase tracking-widest font-bold mt-4">Requiere dirección para continuar</p>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection