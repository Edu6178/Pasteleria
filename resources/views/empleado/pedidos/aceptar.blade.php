@extends('layouts.panel')

@section('title', 'Recepción de Pedidos - Tulipanes')

@section('content')
<div class="mb-8">
    <h2 class="font-serif text-3xl font-bold text-gray-800">Nuevos Pedidos</h2>
    <p class="text-gray-500 mt-1">Revisa y confirma las órdenes que acaban de entrar al sistema.</p>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm border border-green-200">
        <i class="fas fa-check-circle text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm border border-red-200">
        <i class="fas fa-times-circle text-xl"></i>
        <span class="font-bold">{{ session('error') }}</span>
    </div>
@endif

<!-- Filtros de búsqueda rápida -->
<div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 max-w-6xl flex items-center gap-4">
    <div class="relative w-full md:w-1/2">
        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
        <input type="text" id="buscadorRecepcion" onkeyup="filtrarRecepcion()" placeholder="Buscar por Folio o Cliente..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="contenedorPedidos">
    @forelse($pedidos as $pedido)
        <div class="bg-white rounded-[2rem] p-6 border border-pink-50 shadow-sm hover:shadow-md transition-all card-pedido" 
             data-search="{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }} {{ strtolower($pedido->cliente->persona->nombre ?? '') }}">
            
            <div class="flex justify-between items-start mb-4">
                <div class="bg-rosa-claro text-rosa-fuerte px-4 py-1 rounded-full text-xs font-black">
                    NUEVO PEDIDO
                </div>
                <span class="text-xs text-gray-300 font-bold">#{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="mb-6">
                <h4 class="font-bold text-gray-800 text-lg leading-tight mb-1">
                    {{ $pedido->cliente->persona->nombre ?? 'Cliente Web' }} {{ $pedido->cliente->persona->apellido_p ?? '' }}
                </h4>
                <p class="text-xs text-gray-400 flex items-center gap-2">
                    <i class="far fa-clock"></i> Recibido el {{ \Carbon\Carbon::parse($pedido->fecha)->format('d/m/Y h:i A') }}
                </p>
            </div>

            <div class="flex gap-3">
                <form action="{{ route('empleado.pedidos.cancelar', $pedido->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" onclick="return confirm('¿Seguro que deseas RECHAZAR este pedido?')" class="w-full py-3 bg-gray-50 text-gray-400 hover:bg-red-50 hover:text-red-500 rounded-2xl font-bold text-sm transition-all border border-transparent hover:border-red-100">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                </form>
                
                <form action="{{ route('empleado.pedidos.aceptar', $pedido->id) }}" method="POST" class="flex-[1.5]">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-rosa-fuerte text-white hover:bg-rosa-hover rounded-2xl font-bold text-sm shadow-lg shadow-pink-100 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Aceptar Pedido
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center">
            <div class="bg-fondo-suave w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4 border border-pink-50">
                <i class="fas fa-mug-hot text-4xl text-rosa-fuerte/30"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-600">No hay pedidos nuevos</h3>
            <p class="text-gray-400">Todo está bajo control por ahora.</p>
        </div>
    @endforelse
</div>

<script>
    function filtrarRecepcion() {
        let input = document.getElementById('buscadorRecepcion').value.toLowerCase();
        let cards = document.getElementsByClassName('card-pedido');
        
        for (let card of cards) {
            let data = card.getAttribute('data-search');
            if (data.includes(input)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        }
    }
</script>
@endsection