@extends('layouts.panel')

@section('title', 'Catálogo de Delicias - Tulipanes')

@section('content')
<div class="mb-10">
    <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">
        <a href="/" class="hover:text-rosa-fuerte">Inicio</a>
        <i class="fas fa-chevron-right text-[8px]"></i>
        <span class="text-rosa-fuerte">Catálogo</span>
    </div>
    <h2 class="font-serif text-4xl font-bold text-gray-800 tracking-tight">Nuestras Delicias</h2>
    <p class="text-gray-500 mt-2 text-lg">Selecciona tu favorito y nosotros nos encargamos del resto.</p>
</div>

<!-- Filtros de Categoría -->
<div class="flex flex-wrap gap-3 mb-12">
    <button onclick="filtrar('todas')" class="px-8 py-3 rounded-2xl font-bold text-sm bg-white border border-pink-100 text-gray-600 hover:bg-rosa-fuerte hover:text-white hover:shadow-lg hover:shadow-pink-200 transition-all">
        Todos los productos
    </button>
    @foreach($categorias as $cat)
    <button onclick="filtrar('{{ strtolower($cat->tipo_categoria) }}')" class="px-8 py-3 rounded-2xl font-bold text-sm bg-white border border-pink-100 text-gray-600 hover:bg-rosa-fuerte hover:text-white hover:shadow-lg hover:shadow-pink-200 transition-all">
        {{ $cat->tipo_categoria }}
    </button>
    @endforeach
</div>

<!-- Grid de Productos -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
    @foreach($productos as $producto)
    <div class="group bg-white rounded-[3rem] overflow-hidden border border-pink-50 shadow-sm hover:shadow-2xl hover:-translate-y-3 transition-all duration-500 item-pastel flex flex-col h-full" data-cat="{{ strtolower($producto->categoria->tipo_categoria ?? '') }}">
        <!-- Contenedor Imagen -->
        <div class="relative h-72 overflow-hidden">
            @if($producto->stock < 3 && $producto->stock > 0)
            <div class="absolute top-6 left-6 z-10 bg-yellow-400 text-yellow-900 text-[10px] font-black px-4 py-1.5 rounded-full shadow-lg transform -rotate-3">
                POCO STOCK
            </div>
            @elseif($producto->stock <= 0)
            <div class="absolute top-6 left-6 z-10 bg-gray-500 text-white text-[10px] font-black px-4 py-1.5 rounded-full shadow-lg transform -rotate-3">
                AGOTADO
            </div>
            @endif
            
            <a href="{{ route('cliente.catalogo.show', $producto->id) }}" class="block w-full h-full">
                <img src="{{ $producto->foto ? asset('storage/'.$producto->foto) : 'https://via.placeholder.com/600x600?text=Pastel' }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" 
                     alt="{{ $producto->nombre_p }}">
            </a>

            <!-- VERIFICACIÓN DE FAVORITOS EN LA BD -->
            @php
                try {
                    $esFavorito = \App\Models\Favorito::where('cuenta_id', auth()->id())->where('producto_id', $producto->id)->exists();
                } catch (\Exception $e) {
                    $esFavorito = false;
                }
            @endphp

            <!-- Botón de Favorito Dinámico -->
            <button id="btn-favorito-{{ $producto->id }}" onclick="toggleFavorito({{ $producto->id }})" class="absolute top-6 right-6 w-10 h-10 bg-white/90 backdrop-blur-md rounded-full flex items-center justify-center text-xl transition-all shadow-md {{ $esFavorito ? 'text-red-500' : 'text-gray-400 hover:text-rosa-fuerte' }}">
                <i id="icono-corazon-{{ $producto->id }}" class="{{ $esFavorito ? 'fas' : 'far' }} fa-heart transition-transform duration-300"></i>
            </button>
        </div>

        <!-- Información -->
        <div class="p-8 flex-1 flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-black text-rosa-fuerte/50 uppercase tracking-[0.2em]">{{ $producto->categoria->tipo_categoria ?? 'Original' }}</span>
                <h3 class="font-bold text-gray-800 text-xl mt-1 mb-4 leading-tight group-hover:text-rosa-fuerte transition-colors">{{ $producto->nombre_p }}</h3>
            </div>
            
            <div class="flex justify-between items-center pt-4 border-t border-pink-50">
                <p class="text-2xl font-black text-gray-800">${{ number_format($producto->precio, 2) }}</p>
                
                @if($producto->stock > 0)
                <form action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-12 h-12 bg-rosa-fuerte text-white rounded-2xl shadow-lg shadow-pink-100 flex items-center justify-center hover:bg-rosa-hover transition-all" title="Añadir 1 al carrito">
                        <i class="fas fa-plus"></i>
                    </button>
                </form>
                @else
                <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-2xl flex items-center justify-center cursor-not-allowed" title="Agotado">
                    <i class="fas fa-times"></i>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
// Filtro de categorías
function filtrar(cat) {
    const items = document.querySelectorAll('.item-pastel');
    items.forEach(item => {
        if (cat === 'todas' || item.dataset.cat === cat) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

// --- LÓGICA DE FAVORITOS PARA EL CATÁLOGO (Ruta dinámica) ---
function toggleFavorito(productoId) {
    // Ahora buscamos el botón específico usando el ID del producto
    const btn = document.getElementById('btn-favorito-' + productoId);
    const icono = document.getElementById('icono-corazon-' + productoId);
    
    const esFavorito = icono.classList.contains('fas');
    
    // Animación Optimista (Optimistic UI)
    if (esFavorito) {
        icono.classList.replace('fas', 'far');
        btn.classList.remove('text-red-500');
        btn.classList.add('text-gray-400', 'hover:text-rosa-fuerte');
    } else {
        icono.classList.replace('far', 'fas');
        btn.classList.remove('text-gray-400', 'hover:text-rosa-fuerte');
        btn.classList.add('text-red-500');
        icono.classList.add('scale-150');
        setTimeout(() => icono.classList.remove('scale-150'), 300);
    }

    // Petición AJAX al servidor
    let url = "{{ route('cliente.favoritos.toggle', ':id') }}".replace(':id', productoId);

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if(!response.ok) throw new Error('Error en el servidor');
        return response.json();
    })
    .then(data => console.log(data.message))
    .catch(error => {
        console.error('Error:', error);
        // Si falla la conexión, revertimos la animación
        if (esFavorito) {
            icono.classList.replace('far', 'fas');
            btn.classList.remove('text-gray-400', 'hover:text-rosa-fuerte');
            btn.classList.add('text-red-500');
        } else {
            icono.classList.replace('fas', 'far');
            btn.classList.remove('text-red-500');
            btn.classList.add('text-gray-400', 'hover:text-rosa-fuerte');
        }
    });
}
</script>
@endsection