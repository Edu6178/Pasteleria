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

<!-- Grid de Productos (Usando $productos correctamente) -->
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

            <!-- Botón de Favorito -->
            <button class="absolute top-6 right-6 w-10 h-10 bg-white/80 backdrop-blur-md text-gray-400 rounded-full flex items-center justify-center hover:text-rosa-fuerte transition-colors">
                <i class="far fa-heart"></i>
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
                
                <form action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-12 h-12 bg-rosa-fuerte text-white rounded-2xl shadow-lg shadow-pink-100 flex items-center justify-center hover:bg-rosa-hover transition-all">
                        <i class="fas fa-plus"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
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
</script>
@endsection