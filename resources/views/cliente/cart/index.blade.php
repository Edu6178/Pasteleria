@extends('layouts.panel')

@section('title', 'Mi Carrito - Tulipanes')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-10">
        <h2 class="font-serif text-4xl font-bold text-gray-800">Tu Carrito</h2>
        <p class="text-gray-500 mt-2">Revisa tus productos seleccionados antes de finalizar la compra.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm border border-green-200">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Lista de Productos -->
        <div class="flex-1 space-y-6">
            @forelse($items as $item)
            <div class="bg-white rounded-[2.5rem] p-6 border border-pink-50 shadow-sm flex items-center gap-6">
                <div class="w-24 h-24 rounded-2xl overflow-hidden border border-pink-50">
                    <img src="{{ $item->producto->foto ? asset('storage/'.$item->producto->foto) : 'https://via.placeholder.com/200' }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $item->producto->nombre_p }}</h3>
                    <p class="text-rosa-fuerte font-black">${{ number_format($item->producto->precio, 2) }} c/u</p>
                    <p class="text-xs text-gray-400 mt-1">Cantidad: {{ $item->cantidad }}</p>
                </div>
                <div class="text-right">
                    <p class="font-black text-gray-800 text-xl mb-2">${{ number_format($item->producto->precio * $item->cantidad, 2) }}</p>
                    <form action="{{ route('cliente.carrito.eliminar', $item->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-sm font-bold transition-colors">
                            <i class="fas fa-trash-alt mr-1"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-[2.5rem] p-16 border border-pink-50 text-center">
                <div class="w-20 h-20 bg-fondo-suave rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-basket text-3xl text-rosa-fuerte/30"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-600">Tu carrito está vacío</h3>
                <p class="text-gray-400 mb-8">¿Aún no has elegido nada dulce para hoy?</p>
                <a href="{{ route('cliente.catalogo.index') }}" class="inline-flex bg-rosa-fuerte text-white px-8 py-3 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all">
                    Explorar Catálogo
                </a>
            </div>
            @endforelse
        </div>

        <!-- Resumen de Pago -->
        @if($items->count() > 0)
        <div class="w-full lg:w-96">
            <div class="bg-white rounded-[2.5rem] p-8 border border-pink-50 shadow-xl sticky top-8">
                <h3 class="font-serif text-2xl font-bold text-gray-800 mb-6">Resumen</h3>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-gray-500">
                        <span>Subtotal</span>
                        <span class="font-bold text-gray-700">${{ number_format($items->sum(fn($i) => $i->producto->precio * $i->cantidad), 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-500">
                        <span>Envío</span>
                        <span class="text-green-500 font-bold uppercase text-xs">¡Gratis!</span>
                    </div>
                    <div class="border-t border-pink-50 pt-4 flex justify-between items-end">
                        <span class="font-bold text-gray-800">Total</span>
                        <span class="text-3xl font-black text-rosa-fuerte">${{ number_format($items->sum(fn($i) => $i->producto->precio * $i->cantidad), 2) }}</span>
                    </div>
                </div>
                
                <!-- BOTÓN CORREGIDO: Ahora es un enlace 'a' que apunta a la ruta de checkout -->
                <a href="{{ route('cliente.checkout') }}" class="w-full bg-rosa-fuerte text-white py-5 rounded-2xl font-bold text-lg shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center justify-center gap-3 mb-4">
                    Pagar ahora <i class="fas fa-arrow-right"></i>
                </a>

                <p class="text-[10px] text-gray-400 text-center uppercase tracking-widest font-bold">Pago seguro cifrado con SSL</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Sección de Recomendaciones -->
    <div class="mt-20 mb-12">
        <h3 class="font-serif text-3xl font-bold text-gray-800 mb-8">Recomendado para ti</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($recomendaciones as $rec)
            <a href="{{ route('cliente.catalogo.show', $rec->id) }}" class="group bg-white rounded-[2rem] p-4 border border-pink-50 shadow-sm hover:shadow-xl transition-all flex flex-col h-full">
                <div class="aspect-square rounded-2xl overflow-hidden mb-4">
                    <img src="{{ $rec->foto ? asset('storage/'.$rec->foto) : 'https://via.placeholder.com/400x400' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <h4 class="font-bold text-gray-700 text-sm group-hover:text-rosa-fuerte transition-colors mb-2">{{ $rec->nombre_p }}</h4>
                <p class="text-rosa-fuerte font-black mt-auto text-lg">${{ number_format($rec->precio, 2) }}</p>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection