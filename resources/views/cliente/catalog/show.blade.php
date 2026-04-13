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
    <div class="bg-white rounded-[3rem] shadow-sm border border-pink-50 overflow-hidden flex flex-col md:flex-row gap-0 md:gap-12 p-4 md:p-12 mb-12 relative">
        
        <!-- Galería de Imagen -->
        <div class="w-full md:w-1/2 relative">
            <div class="aspect-square rounded-[2.5rem] overflow-hidden border border-pink-50 shadow-inner group relative">
                <img id="main-product-image" src="{{ $producto->foto ? asset('storage/'.$producto->foto) : 'https://via.placeholder.com/800x800?text=Tulipanes' }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" 
                     alt="{{ $producto->nombre_p }}">
            </div>
            
            <!-- BOTÓN DE FAVORITOS CORREGIDO -->
            @php
                try {
                    $esFavorito = \App\Models\Favorito::where('cuenta_id', auth()->id())->where('producto_id', $producto->id)->exists();
                } catch (\Exception $e) {
                    $esFavorito = false;
                }
            @endphp
            
            <div class="absolute top-4 right-4 z-10">
                <button type="button" id="btn-favorito" onclick="toggleFavorito({{ $producto->id }})" class="w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-xl transition-all shadow-md {{ $esFavorito ? 'text-red-500' : 'text-gray-400 hover:text-rosa-fuerte' }}">
                    <i id="icono-corazon" class="{{ $esFavorito ? 'fas' : 'far' }} fa-heart transition-transform duration-300"></i>
                </button>
            </div>
        </div>

        <!-- Información y Compra -->
        <div class="w-full md:w-1/2 mt-8 md:mt-0 flex flex-col justify-center">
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

            <!-- ÁREA DINÁMICA DE COMPRA -->
            @if($producto->stock > 0)
                <form id="form-add-cart" action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="flex items-center gap-6">
                        <div class="flex items-center border border-pink-100 rounded-full bg-white p-1">
                            <button type="button" onclick="restarCantidad()" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="cantidad" id="input-cantidad" value="1" min="1" max="{{ $producto->stock }}" class="w-12 text-center font-bold text-gray-700 focus:outline-none bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" readonly>
                            <button type="button" onclick="sumarCantidad()" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <button type="submit" id="btn-add-cart" class="flex-1 bg-rosa-fuerte text-white font-bold py-4 px-6 rounded-2xl shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center justify-center gap-3">
                            <i class="fas fa-shopping-basket"></i> Agregar al carrito
                        </button>
                    </div>

                    <p id="stock-mensaje" class="text-xs font-bold text-green-600 mt-2 transition-colors duration-300">
                        <i class="fas fa-check-circle mr-1"></i> Stock disponible: {{ $producto->stock }} unidades
                    </p>

                    <a href="{{ route('cliente.carrito') }}" class="w-full flex items-center justify-center gap-3 bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-4 rounded-2xl hover:bg-rosa-claro transition-all mt-4">
                        <i class="fas fa-bolt"></i> Ir a Pagar / Ver Carrito
                    </a>
                </form>
            @else
                <div class="p-6 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-4 text-red-500 mb-6">
                    <i class="fas fa-exclamation-circle text-3xl"></i>
                    <div>
                        <p class="font-bold text-lg">¡Producto Agotado!</p>
                        <p class="text-sm">Por el momento no tenemos existencias, pero vuelve pronto.</p>
                    </div>
                </div>
            @endif

            <div class="mt-10 space-y-4 pt-8 border-t border-pink-50">
                <a href="#" class="text-xs font-bold text-rosa-fuerte/70 hover:text-rosa-fuerte underline uppercase tracking-widest">Términos y condiciones</a>
                <div class="space-y-3">
                    <p class="text-[11px] text-gray-400 italic flex items-start gap-2"><i class="fas fa-info-circle mt-0.5 text-rosa-fuerte"></i><span>*Antes de realizar el pedido para entrega el mismo día por favor verifique disponibilidad en WhatsApp.</span></p>
                    <p class="text-[11px] text-gray-400 italic flex items-start gap-2"><i class="fas fa-truck mt-0.5 text-rosa-fuerte"></i><span>*Envíos mínimo a los 24 horas después de haber realizado el pedido.</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // --- LÓGICA DE FAVORITOS CORREGIDA (Ruta dinámica) ---
    function toggleFavorito(productoId) {
        const btn = document.getElementById('btn-favorito');
        const icono = document.getElementById('icono-corazon');
        
        const esFavorito = icono.classList.contains('fas');
        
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

        // Usamos la URL que nos da Laravel directamente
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
            // Revertir color si falló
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

    // --- LÓGICA DE CANTIDAD Y LÍMITE DE STOCK ---
    function sumarCantidad() {
        let input = document.getElementById('input-cantidad');
        let max = parseInt(input.getAttribute('max'));
        let mensaje = document.getElementById('stock-mensaje');

        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
            mensaje.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Stock disponible: ${max} unidades`;
            mensaje.className = "text-xs font-bold text-green-600 mt-2 transition-colors duration-300";
        } else {
            mensaje.innerHTML = `<i class="fas fa-exclamation-triangle mr-1"></i> ¡Límite alcanzado! Solo tenemos ${max} disponibles.`;
            mensaje.className = "text-xs font-bold text-red-500 mt-2 transition-colors duration-300 scale-105 transform inline-block";
            setTimeout(() => { mensaje.classList.remove('scale-105', 'transform'); }, 300);
        }
    }

    function restarCantidad() {
        let input = document.getElementById('input-cantidad');
        let max = parseInt(input.getAttribute('max'));
        let mensaje = document.getElementById('stock-mensaje');

        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            mensaje.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Stock disponible: ${max} unidades`;
            mensaje.className = "text-xs font-bold text-green-600 mt-2 transition-colors duration-300";
        }
    }

    // --- AJAX Y ANIMACIÓN HACIA EL SIDEBAR ---
    const formAddCart = document.getElementById('form-add-cart');
    
    if (formAddCart) {
        formAddCart.addEventListener('submit', function(e) {
            e.preventDefault();

            const btnSubmit = document.getElementById('btn-add-cart');
            const originalContent = btnSubmit.innerHTML;
            
            btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Añadiendo...';
            btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            btnSubmit.disabled = true;

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => {
                if(response.ok) {
                    animarVueloAlCarritoSidebar();

                    setTimeout(() => {
                        const cartLink = document.querySelector('a[href="{{ route('cliente.carrito') }}"]');
                        if (cartLink) {
                            const badge = cartLink.querySelector('span.bg-rosa-fuerte');
                            if (badge) {
                                let qty = parseInt(document.getElementById('input-cantidad').value);
                                badge.innerText = parseInt(badge.innerText || 0) + qty;
                                badge.classList.add('scale-150');
                                setTimeout(() => badge.classList.remove('scale-150'), 300);
                            }
                        }
                    }, 800);

                    btnSubmit.innerHTML = '<i class="fas fa-check"></i> ¡Añadido con éxito!';
                    btnSubmit.classList.replace('bg-rosa-fuerte', 'bg-green-500');
                    btnSubmit.classList.replace('hover:bg-rosa-hover', 'hover:bg-green-600');

                    setTimeout(() => {
                        btnSubmit.innerHTML = originalContent;
                        btnSubmit.classList.replace('bg-green-500', 'bg-rosa-fuerte');
                        btnSubmit.classList.replace('hover:bg-green-600', 'hover:bg-rosa-hover');
                        btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                        btnSubmit.disabled = false;
                        document.getElementById('input-cantidad').value = 1;
                    }, 2000);
                }
            }).catch(error => console.error('Error al añadir:', error));
        });
    }

    function animarVueloAlCarritoSidebar() {
        const cartLink = document.querySelector('a[href="{{ route('cliente.carrito') }}"]');
        const iconDestino = cartLink ? cartLink.querySelector('.fa-shopping-cart') : null;
        const imagenOrigen = document.getElementById('main-product-image');

        if (!iconDestino || !imagenOrigen) return;

        const imgVoladora = imagenOrigen.cloneNode();
        const rectOrigen = imagenOrigen.getBoundingClientRect();
        const rectDestino = iconDestino.getBoundingClientRect();

        imgVoladora.style.position = 'fixed';
        imgVoladora.style.top = rectOrigen.top + 'px';
        imgVoladora.style.left = rectOrigen.left + 'px';
        imgVoladora.style.width = rectOrigen.width + 'px';
        imgVoladora.style.height = rectOrigen.height + 'px';
        imgVoladora.style.zIndex = '9999';
        imgVoladora.style.objectFit = 'cover';
        imgVoladora.style.borderRadius = '20px';
        imgVoladora.style.transition = 'all 0.8s cubic-bezier(0.25, 1, 0.5, 1)'; 
        
        document.body.appendChild(imgVoladora);

        requestAnimationFrame(() => {
            setTimeout(() => {
                imgVoladora.style.top = (rectDestino.top - 10) + 'px';
                imgVoladora.style.left = (rectDestino.left - 10) + 'px';
                imgVoladora.style.width = '30px';
                imgVoladora.style.height = '30px';
                imgVoladora.style.opacity = '0.3';
                imgVoladora.style.borderRadius = '50%';
            }, 50);
        });

        setTimeout(() => {
            imgVoladora.remove();
            iconDestino.classList.add('scale-150', 'text-rosa-fuerte');
            setTimeout(() => iconDestino.classList.remove('scale-150', 'text-rosa-fuerte'), 300);
        }, 850);
    }
</script>
@endsection