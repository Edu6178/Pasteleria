@extends('layouts.app')

@section('title', 'Catálogo de Productos - Tulipanes')

@section('content')

    <div class="bg-rosa-fuerte text-white py-12">
        <div class="container mx-auto px-4 max-w-7xl text-center">
            <h1 class="font-serif text-4xl md:text-5xl font-bold uppercase tracking-widest mb-4">Catálogo Tulipanes</h1>
            <p class="text-rosa-claro text-lg">Descubre el sabor de tus mejores momentos.</p>
        </div>
    </div>

    <div class="bg-white py-12 min-h-screen">
        <div class="container mx-auto px-4 max-w-7xl">
            
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 pb-4 border-b border-gray-100">
                <p class="text-gray-500 font-bold mb-4 md:mb-0">Mostrando {{ $productos->count() }} productos</p>
                
                <div class="relative group z-40">
                    <button class="bg-white border-2 border-rosa-fuerte text-rosa-fuerte px-6 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-rosa-fuerte hover:text-white transition-colors cursor-pointer">
                        Filtrar por Categoría <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                    <ul class="absolute right-0 mt-2 w-64 bg-white shadow-2xl border border-gray-100 rounded-xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top group-hover:scale-100 scale-95">
                        <li>
                            <a href="{{ route('productos') }}" class="block px-5 py-3 text-sm text-gray-800 hover:bg-rosa-claro hover:text-rosa-fuerte font-black border-b border-gray-50 transition-colors">
                                Todos los productos
                            </a>
                        </li>
                        @foreach($categorias as $cat)
                            <li>
                                <a href="{{ route('productos', ['categoria' => $cat->id]) }}" class="block px-5 py-3 text-sm text-gray-600 hover:bg-rosa-claro hover:text-rosa-fuerte border-b border-gray-50 transition-colors font-medium">
                                    {{ $cat->nombre_c ?? $cat->tipo_categoria }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @forelse($productos as $prod)
                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-500 group relative flex flex-col">
                        
                        <!-- AHORA ESTO ES UN ENLACE AL DETALLE DEL PRODUCTO -->
                        <a href="{{ route('producto.detalle', $prod->id) }}" class="relative h-64 bg-gray-50 flex items-center justify-center overflow-hidden block">
                            @if($prod->foto)
                                <img src="{{ asset('storage/' . $prod->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <i class="fas fa-birthday-cake text-6xl text-gray-200"></i>
                            @endif
                            
                            <div class="absolute bottom-0 left-0 w-full bg-rosa-fuerte/90 backdrop-blur-sm text-white text-center py-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 font-bold tracking-widest text-xs uppercase">
                                Vista Rápida
                            </div>
                        </a>
                        
                        <div class="p-6 flex flex-col flex-1 justify-between">
                            <div>
                                <a href="{{ route('producto.detalle', $prod->id) }}">
                                    <h3 class="font-bold text-gray-800 text-lg mb-1 hover:text-rosa-fuerte transition-colors line-clamp-1">{{ $prod->nombre_p }}</h3>
                                </a>
                                <p class="text-[10px] text-gray-400 mb-3 uppercase tracking-wider font-black">{{ $prod->categoria->nombre_c ?? $prod->categoria->tipo_categoria ?? 'General' }}</p>
                                <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $prod->descripcion }}</p>
                            </div>
                            
                            <div class="flex justify-between items-end border-t border-gray-50 pt-4 mt-auto">
                                <div>
                                    <span class="text-[10px] text-gray-400 block mb-0.5 uppercase tracking-wider font-bold">Desde</span>
                                    <span class="font-black text-xl text-gray-800">${{ number_format($prod->precio, 2) }}</span>
                                </div>
                                <a href="{{ route('producto.detalle', $prod->id) }}" class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center hover:bg-rosa-fuerte hover:text-white transition-colors shadow-sm" title="Ver Producto">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <i class="fas fa-cookie-bite text-6xl text-pink-200 mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-800">No hay productos disponibles</h3>
                        <p class="text-gray-500 mt-2">Prueba seleccionando otra categoría en el menú superior.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection