@extends('layouts.panel')

@section('title', 'Mis Favoritos - Tulipanes')

@section('content')
<div class="max-w-6xl mx-auto">
    
    <!-- Encabezado -->
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-pink-50 pb-6">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800 flex items-center gap-3">
                <i class="fas fa-heart text-rosa-fuerte"></i> Mi Lista de Deseos
            </h2>
            <p class="text-gray-500 mt-1">Pasteles y postres que te robaron el corazón, guardados para tu próxima celebración.</p>
        </div>
        <div class="bg-white px-5 py-2.5 rounded-full shadow-sm border border-pink-100 font-bold text-rosa-fuerte">
            {{ $favoritos->count() }} guardados
        </div>
    </div>

    @if($favoritos->count() > 0)
        <!-- Cuadrícula de Favoritos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($favoritos as $fav)
                @if($fav->producto) <!-- Verificamos que el producto aún exista en la tienda -->
                    <div class="bg-white border border-pink-50 rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col relative" id="card-favorito-{{ $fav->id }}">
                        
                        <!-- Botón para Eliminar de Favoritos -->
                        <button onclick="eliminarFavorito({{ $fav->producto_id }}, {{ $fav->id }})" class="absolute top-4 right-4 z-10 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-500 hover:text-gray-400 hover:bg-gray-100 transition-colors shadow-sm" title="Quitar de la lista">
                            <i class="fas fa-heart"></i>
                        </button>

                        <!-- Imagen -->
                        <a href="{{ route('cliente.catalogo.show', $fav->producto_id) }}" class="relative h-56 bg-gray-50 flex items-center justify-center overflow-hidden block">
                            @if($fav->producto->foto)
                                <img src="{{ asset('storage/' . $fav->producto->foto) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <i class="fas fa-birthday-cake text-6xl text-gray-200"></i>
                            @endif
                        </a>
                        
                        <!-- Info y Botón -->
                        <div class="p-6 flex flex-col flex-1 justify-between">
                            <div class="mb-4">
                                <a href="{{ route('cliente.catalogo.show', $fav->producto_id) }}">
                                    <h3 class="font-bold text-gray-800 text-lg leading-tight hover:text-rosa-fuerte transition-colors line-clamp-2">{{ $fav->producto->nombre_p }}</h3>
                                </a>
                                <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-widest font-black">{{ $fav->producto->categoria->nombre_c ?? 'Pastelería' }}</p>
                            </div>
                            
                            <div class="flex flex-col gap-3 mt-auto">
                                <span class="font-black text-2xl text-rosa-fuerte">${{ number_format($fav->producto->precio, 2) }}</span>
                                
                                @if($fav->producto->stock > 0)
                                    <form action="{{ route('cliente.carrito.agregar', $fav->producto_id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="w-full bg-rosa-claro text-rosa-fuerte font-bold py-3 rounded-xl hover:bg-rosa-fuerte hover:text-white transition-colors flex items-center justify-center gap-2">
                                            <i class="fas fa-shopping-basket"></i> Mover al Carrito
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="w-full bg-gray-100 text-gray-400 font-bold py-3 rounded-xl cursor-not-allowed flex items-center justify-center gap-2">
                                        <i class="fas fa-exclamation-circle"></i> Agotado
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <!-- Estado Vacío -->
        <div class="bg-white rounded-[3rem] p-12 text-center shadow-sm border border-pink-50 flex flex-col items-center justify-center min-h-[400px]">
            <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mb-6">
                <i class="far fa-heart text-4xl text-rosa-fuerte"></i>
            </div>
            <h3 class="font-serif text-3xl font-bold text-gray-800 mb-2">Tu lista de deseos está vacía</h3>
            <p class="text-gray-500 max-w-md mx-auto mb-8">Aún no has guardado ningún producto. Explora nuestro catálogo y presiona el corazón en los pasteles que más te gusten.</p>
            <a href="{{ route('cliente.catalogo.index') }}" class="bg-rosa-fuerte text-white font-bold px-8 py-4 rounded-full shadow-lg shadow-pink-200 hover:bg-rosa-hover hover:-translate-y-1 transition-all">
                Explorar el Catálogo
            </a>
        </div>
    @endif
</div>

<!-- Script para eliminar un favorito sin recargar la página -->
<script>
    function eliminarFavorito(productoId, favoritoId) {
        // Hacemos la misma petición AJAX que creamos en el paso anterior
        fetch(`/cliente/favoritos/toggle/${productoId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'removed') {
                // Hacemos que la tarjeta desaparezca con una animación suave
                let card = document.getElementById(`card-favorito-${favoritoId}`);
                card.style.transition = "all 0.4s ease";
                card.style.transform = "scale(0.9)";
                card.style.opacity = "0";
                
                setTimeout(() => {
                    card.remove();
                    // Si se quedan sin favoritos, lo ideal sería recargar para mostrar el mensaje de "vacío"
                    if(document.querySelectorAll('[id^="card-favorito-"]').length === 0) {
                        window.location.reload();
                    }
                }, 400);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hubo un problema al intentar quitarlo de tu lista.');
        });
    }
</script>
@endsection