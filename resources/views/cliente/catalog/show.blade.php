@extends('layouts.panel')

@section('title', $producto->nombre_p . ' - Tulipanes')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Navegación y Botón Regresar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div class="flex items-center gap-2 text-xs font-bold text-gray-400 uppercase tracking-widest">
            <a href="/" class="hover:text-rosa-fuerte">Inicio</a>
            <i class="fas fa-chevron-right text-[8px]"></i>
            <a href="{{ route('cliente.catalogo.index') }}" class="hover:text-rosa-fuerte">Catálogo</a>
            <i class="fas fa-chevron-right text-[8px]"></i>
            <span class="text-rosa-fuerte">{{ $producto->categoria->tipo_categoria ?? 'Pastel' }}</span>
        </div>
        
        <a href="{{ route('cliente.catalogo.index') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-rosa-fuerte font-bold transition-colors">
            <i class="fas fa-arrow-left"></i> Regresar al catálogo
        </a>
    </div>

    <!-- Sección Principal del Producto -->
    <div class="bg-white rounded-[3rem] shadow-sm border border-pink-50 overflow-hidden flex flex-col md:flex-row gap-0 md:gap-12 p-4 md:p-12 mb-12">
        
        <!-- Galería de Imagen -->
        <div class="w-full md:w-1/2">
            <div class="aspect-square rounded-[2.5rem] overflow-hidden border border-pink-50 shadow-inner group">
                <img src="{{ $producto->foto ? asset('storage/'.$producto->foto) : 'https://via.placeholder.com/800x800?text=Tulipanes' }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                     alt="{{ $producto->nombre_p }}">
            </div>
        </div>

        <!-- Información y Compra -->
        <div class="w-full md:w-1/2 mt-8 md:mt-0 flex flex-col">
            <h1 class="font-serif text-4xl font-bold text-gray-800 leading-tight mb-2">{{ $producto->nombre_p }}</h1>
            
            <div class="flex items-center gap-4 mb-6">
                <p class="text-3xl font-black text-rosa-fuerte">${{ number_format($producto->precio, 2) }}</p>
                <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">(Impuesto incluido)</span>
            </div>

            <div class="bg-fondo-suave/50 rounded-2xl p-6 border border-pink-50 mb-8">
                <p class="text-gray-600 leading-relaxed italic text-sm">
                    {{ $producto->descripcion ?? 'Nuestra receta clásica elaborada con los mejores ingredientes locales y un toque artesanal único de Tulipanes.' }}
                </p>
            </div>

            <!-- Selector de Cantidad y Botones -->
            <div class="space-y-6">
                <div class="flex items-center gap-6">
                    <div class="flex items-center border border-pink-100 rounded-full bg-white p-1">
                        <button type="button" onclick="cambiarCantidad(-1)" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                            <i class="fas fa-minus"></i>
                        </button>
                        <!-- Usamos data-max para pasar el stock de forma segura al JS -->
                        <input type="number" id="cantidadInput" value="1" min="1" data-max="{{ $producto->stock ?? 1 }}" class="w-12 text-center font-bold text-gray-700 focus:outline-none bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" readonly>
                        <button type="button" onclick="cambiarCantidad(1)" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    
                    <button class="flex-1 bg-rosa-fuerte text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-shopping-cart"></i> Agregar al carrito
                    </button>
                </div>

                <button class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-4 rounded-2xl hover:bg-rosa-claro transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-bolt"></i> Comprar ahora
                </button>
            </div>

            <!-- Notas Adicionales -->
            <div class="mt-10 space-y-4 pt-8 border-t border-pink-50">
                <a href="#" class="text-xs font-bold text-rosa-fuerte/70 hover:text-rosa-fuerte underline uppercase tracking-widest">Términos y condiciones</a>
                
                <div class="space-y-3">
                    <p class="text-[11px] text-gray-400 italic flex items-start gap-2">
                        <i class="fas fa-info-circle mt-0.5 text-rosa-fuerte"></i>
                        <span>*Antes de realizar el pedido para entrega el mismo día por favor verifique disponibilidad en WhatsApp.</span>
                    </p>
                    <p class="text-[11px] text-gray-400 italic flex items-start gap-2">
                        <i class="fas fa-truck mt-0.5 text-rosa-fuerte"></i>
                        <span>*Envíos mínimo a los 24 horas después de haber realizado el pedido.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Relacionados -->
    @if($relacionados->count() > 0)
    <div class="mb-12">
        <h3 class="font-serif text-2xl font-bold text-gray-800 mb-8">También te podría gustar...</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relacionados as $rel)
            <a href="{{ route('cliente.catalogo.show', $rel->id) }}" class="group bg-white rounded-3xl p-4 border border-pink-50 shadow-sm hover:shadow-xl transition-all h-full flex flex-col">
                <div class="aspect-square rounded-2xl overflow-hidden mb-4">
                    <img src="{{ $rel->foto ? asset('storage/'.$rel->foto) : 'https://via.placeholder.com/400x400' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="{{ $rel->nombre_p }}">
                </div>
                <h4 class="font-bold text-gray-700 text-sm group-hover:text-rosa-fuerte transition-colors line-clamp-2 mb-2">{{ $rel->nombre_p }}</h4>
                <!-- Corregido: price -> precio -->
                <p class="text-rosa-fuerte font-black mt-auto text-lg">${{ number_format($rel->precio, 2) }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    /**
     * Maneja el cambio de cantidad asegurando que no exceda el stock disponible.
     * Obtenemos el stock desde el atributo data-max para evitar errores de sintaxis en el script.
     */
    function cambiarCantidad(cambio) {
        const input = document.getElementById('cantidadInput');
        const maxStock = parseInt(input.getAttribute('data-max')) || 1;
        let valorActual = parseInt(input.value) || 1;
        
        let nuevoValor = valorActual + cambio;
        
        if (nuevoValor >= 1 && nuevoValor <= maxStock) {
            input.value = nuevoValor;
        }
    }
</script>
@endsection