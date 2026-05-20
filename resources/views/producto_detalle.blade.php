@extends('layouts.app')

@section('title', $producto->nombre_p . ' - Tulipanes')

@section('content')

    <!-- Animación CSS Personalizada para la aparición de los botones -->
    <style>
        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(25px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-up-fade {
            animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>

    @php
        // MAGIA 1: Calculamos el Stock REAL restando lo que el cliente ya tiene en su carrito
        $enCarrito = 0;
        if(auth()->check()) {
            try {
                $item = \App\Models\Carrito::where('cuenta_id', auth()->id())->where('producto_id', $producto->id)->first();
                if($item) {
                    $enCarrito = $item->cantidad;
                }
            } catch (\Exception $e) {}
        }
        $stockRealDisponible = max(0, $producto->stock - $enCarrito);
        
        // Obtenemos el rol del usuario que está viendo la página
        $rolActual = auth()->check() ? strtolower(auth()->user()->rol->nombre_rol ?? '') : 'invitado';
    @endphp

    <!-- Migas de pan -->
    <div class="bg-gray-50 py-4 border-b border-gray-200">
        <div class="container mx-auto px-4 max-w-7xl">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                <a href="{{ route('home') }}" class="hover:text-rosa-fuerte">Inicio</a> 
                <span class="mx-2">/</span> 
                <a href="{{ route('productos') }}" class="hover:text-rosa-fuerte">Tienda</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">{{ $producto->nombre_p }}</span>
            </p>
        </div>
    </div>

    <!-- Contenedor Principal del Producto -->
    <div class="container mx-auto px-4 py-12 max-w-7xl bg-white min-h-screen">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
            
            <!-- Izquierda: Imagen del Producto -->
            <div class="relative rounded-2xl overflow-hidden bg-gray-50 shadow-md">
                @if($producto->foto)
                    <img id="main-product-image" src="{{ asset('storage/' . $producto->foto) }}" alt="{{ $producto->nombre_p }}" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
                @else
                    <div id="main-product-image" class="w-full h-96 flex items-center justify-center bg-gray-100">
                        <i class="fas fa-birthday-cake text-8xl text-gray-200"></i>
                    </div>
                @endif
                
                <!-- BOTÓN DE FAVORITOS -->
                @php
                    $esFavorito = false;
                    if(auth()->check()) {
                        try {
                            $esFavorito = \App\Models\Favorito::where('cuenta_id', auth()->id())->where('producto_id', $producto->id)->exists();
                        } catch (\Exception $e) {}
                    }
                @endphp
                
                <div class="absolute top-4 right-4 z-10">
                    @auth
                        <button type="button" id="btn-favorito" onclick="toggleFavorito({{ $producto->id }})" class="w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-xl transition-all shadow-md {{ $esFavorito ? 'text-red-500' : 'text-gray-400 hover:text-rosa-fuerte' }}">
                            <i id="icono-corazon" class="{{ $esFavorito ? 'fas' : 'far' }} fa-heart transition-transform duration-300"></i>
                        </button>
                    @else
                        <button type="button" onclick="abrirModalAuth()" class="w-12 h-12 rounded-full bg-white/90 backdrop-blur-sm text-gray-400 flex items-center justify-center text-xl hover:text-rosa-fuerte transition-all shadow-md">
                            <i class="far fa-heart"></i>
                        </button>
                    @endauth
                </div>
            </div>

            <!-- Derecha: Detalles y Compra -->
            <div class="flex flex-col justify-center">
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-gray-800 mb-2">{{ $producto->nombre_p }}</h1>
                
                <div class="mb-6 border-b border-gray-100 pb-6">
                    <p class="text-gray-500 text-sm font-bold uppercase tracking-widest mb-1">Precio</p>
                    <p class="font-black text-3xl text-gray-800" id="product-price" data-precio="{{ $producto->precio }}">${{ number_format($producto->precio, 2) }}</p>
                </div>

                <div class="text-gray-600 mb-8 leading-relaxed">
                    <p>{{ $producto->descripcion ?? 'Si estás buscando un producto que sorprenda desde el primer momento, esta es la elección perfecta. Elaborado con ingredientes de la más alta calidad para garantizar un sabor inolvidable.' }}</p>
                </div>

                <!-- Selectores de Características -->
                <div class="space-y-4 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-800 uppercase tracking-widest mb-2">Tamaño / Porciones</label>
                        <select class="w-full border border-gray-300 rounded-lg py-3 px-4 text-gray-600 focus:outline-none focus:border-rosa-fuerte appearance-none bg-white">
                            <option>Estándar (Como en la imagen)</option>
                            <option>Chico (10 - 12 personas)</option>
                            <option>Mediano (20 - 25 personas)</option>
                            <option>Grande (35 - 40 personas)</option>
                        </select>
                    </div>
                </div>

                <!-- ========================================================= -->
                <!-- ÁREA DE BOTONES (CON LÓGICA DE ROLES Y ANIMACIÓN)         -->
                <!-- ========================================================= -->
                <div class="animate-slide-up-fade opacity-0">
                    
                    @if($rolActual === 'admin' || $rolActual === 'administrador' || $rolActual === 'empleado')
                        <!-- MODO PERSONAL: BLOQUEADO -->
                        <div class="mb-8 p-6 bg-gray-900 text-white rounded-2xl shadow-xl border-t-4 border-rosa-fuerte relative overflow-hidden group">
                            <i class="fas fa-user-shield absolute -right-4 -bottom-4 text-6xl opacity-10 transform -rotate-12 group-hover:scale-125 transition-transform duration-500"></i>
                            <div class="relative z-10 flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center text-rosa-fuerte text-xl shadow-inner">
                                    <i class="fas fa-ban"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg leading-none mb-1">Modo Personal</h3>
                                    <p class="text-xs text-gray-400">Las compras están deshabilitadas para tu rol.</p>
                                </div>
                            </div>
                        </div>

                    @elseif($stockRealDisponible > 0)
                        
                        @if($rolActual === 'cliente')
                            <!-- CLIENTE: MODO COMPRA NORMAL -->
                            <form id="form-add-cart" action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST" class="mb-8">
                                @csrf
                                <div class="flex flex-wrap gap-4 items-center">
                                    <div class="flex items-center border border-gray-300 rounded-lg h-12 relative bg-white">
                                        <button type="button" onclick="restarCantidad()" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold transition-colors">-</button>
                                        <input type="number" name="cantidad" id="input-cantidad" value="1" min="1" max="{{ $stockRealDisponible }}" class="w-12 text-center font-bold text-gray-800 focus:outline-none bg-transparent" readonly>
                                        <button type="button" onclick="sumarCantidad()" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold transition-colors">+</button>
                                    </div>
                                    <button type="submit" id="btn-add-cart" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-all duration-300 tracking-widest text-sm uppercase flex justify-center items-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                        <i class="fas fa-shopping-basket"></i> Añadir al carrito
                                    </button>
                                </div>
                                <p id="stock-mensaje" class="text-xs font-bold text-green-600 mt-3 transition-colors duration-300">
                                    <i class="fas fa-check-circle mr-1"></i> Puedes añadir: <span id="span-stock-num">{{ $stockRealDisponible }}</span> unidades máximo.
                                </p>
                            </form>
                        
                        @else
                            <!-- VISITANTE: GANCHO PARA REGISTRARSE -->
                            <div class="mb-8">
                                <div class="flex flex-wrap gap-4 items-center">
                                    <div class="flex items-center border border-gray-300 rounded-lg h-12 opacity-50 cursor-not-allowed bg-gray-50">
                                        <button type="button" class="px-4 text-gray-400 font-bold" disabled>-</button>
                                        <input type="text" value="1" disabled class="w-12 text-center font-bold text-gray-400 bg-transparent">
                                        <button type="button" class="px-4 text-gray-400 font-bold" disabled>+</button>
                                    </div>
                                    <button type="button" onclick="abrirModalAuth()" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-all duration-300 tracking-widest text-sm uppercase flex items-center justify-center gap-2 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                        <i class="fas fa-lock text-xs"></i> Añadir al carrito
                                    </button>
                                </div>
                                <p class="text-xs font-bold text-green-600 mt-3">
                                    <i class="fas fa-check-circle mr-1"></i> Stock disponible: {{ $producto->stock }} unidades
                                </p>
                            </div>
                        @endif

                    @elseif($producto->stock > 0 && $stockRealDisponible <= 0)
                        <!-- EL CLIENTE YA METIÓ TODO EL STOCK EN SU CARRITO -->
                        <div class="mb-8 p-4 bg-orange-50 border border-orange-100 rounded-xl flex items-center gap-4 text-orange-500 transform hover:scale-[1.02] transition-transform shadow-sm">
                            <i class="fas fa-shopping-basket text-3xl"></i>
                            <div>
                                <p class="font-bold text-lg">¡Límite en carrito!</p>
                                <p class="text-sm">Ya tienes las {{ $producto->stock }} unidades disponibles apartadas en tu carrito.</p>
                            </div>
                        </div>
                    @else
                        <!-- AGOTADO TOTAL -->
                        <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-xl flex items-center gap-4 text-red-500 transform hover:scale-[1.02] transition-transform shadow-sm">
                            <i class="fas fa-exclamation-circle text-3xl"></i>
                            <div>
                                <p class="font-bold text-lg">¡Producto Agotado!</p>
                                <p class="text-sm">Por el momento no tenemos existencias de este producto, pero vuelve pronto.</p>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- ========================================================= -->

                <!-- Metadatos del Producto -->
                <div class="border-t border-gray-100 pt-6 text-sm text-gray-500 space-y-2">
                    <p><span class="font-bold text-gray-800 mr-2">SKU:</span> PROD-{{ str_pad($producto->id, 4, '0', STR_PAD_LEFT) }}</p>
                    <p><span class="font-bold text-gray-800 mr-2">Categoría:</span> {{ $producto->categoria->nombre_c ?? 'Pasteles' }}</p>
                </div>

            </div>
        </div>
    </div>

    <!-- MODAL DE INVITACIÓN A REGISTRO -->
    @guest
    <div id="modalAuth" class="fixed inset-0 bg-black/60 z-[70] hidden flex items-center justify-center backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 transition-transform duration-300" id="modalAuthContent">
            <div class="bg-rosa-claro/30 p-8 text-center relative">
                <button onclick="cerrarModalAuth()" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white text-gray-400 hover:text-rosa-fuerte hover:bg-pink-50 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
                <div class="w-20 h-20 bg-white rounded-full mx-auto flex items-center justify-center shadow-md mb-4 text-rosa-fuerte text-3xl">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="font-serif text-2xl font-bold text-gray-800">¡Casi es tuyo!</h3>
            </div>
            <div class="p-8 text-center">
                <p class="text-gray-600 mb-8">Tienes que registrarte o iniciar sesión para poder añadir este producto a tu canasta o a favoritos.</p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('login') }}" class="w-full bg-rosa-fuerte text-white font-bold py-3 rounded-xl hover:bg-pink-600 transition-colors shadow-lg shadow-pink-200">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-3 rounded-xl hover:bg-rosa-claro transition-colors">Crear Cuenta Nueva</a>
                </div>
            </div>
        </div>
    </div>
    @endguest

    <!-- SCRIPT DE MAGIA (LÍMITE DE STOCK, ANIMACIÓN Y ACTUALIZACIÓN EN VIVO) -->
    <script>
        // --- LÓGICA DE FAVORITOS ---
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

            let url = "{{ route('cliente.favoritos.toggle', ':id') }}".replace(':id', productoId);

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .catch(error => { console.error('Error:', error); });
        }

        // LÓGICA DE CANTIDAD (Con validación dinámica)
        function sumarCantidad() {
            let input = document.getElementById('input-cantidad');
            let max = parseInt(input.getAttribute('max'));
            let mensaje = document.getElementById('stock-mensaje');

            if (parseInt(input.value) < max) {
                input.value = parseInt(input.value) + 1;
                mensaje.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Puedes añadir: <span id="span-stock-num">${max}</span> unidades máximo.`;
                mensaje.className = "text-xs font-bold text-green-600 mt-3 transition-colors duration-300";
            } else {
                mensaje.innerHTML = `<i class="fas fa-exclamation-triangle mr-1"></i> ¡Límite! Solo puedes agregar ${max} más a tu carrito.`;
                mensaje.className = "text-xs font-bold text-red-500 mt-3 transition-colors duration-300 scale-105 transform inline-block";
                setTimeout(() => { mensaje.classList.remove('scale-105', 'transform'); }, 300);
            }
        }

        function restarCantidad() {
            let input = document.getElementById('input-cantidad');
            let max = parseInt(input.getAttribute('max'));
            let mensaje = document.getElementById('stock-mensaje');

            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                mensaje.innerHTML = `<i class="fas fa-check-circle mr-1"></i> Puedes añadir: <span id="span-stock-num">${max}</span> unidades máximo.`;
                mensaje.className = "text-xs font-bold text-green-600 mt-3 transition-colors duration-300";
            }
        }

        // MODAL VISITANTES
        function abrirModalAuth() {
            const modal = document.getElementById('modalAuth');
            const modalContent = document.getElementById('modalAuthContent');
            if(modal) {
                modal.classList.remove('hidden');
                setTimeout(() => { modal.classList.remove('opacity-0'); modalContent.classList.remove('scale-95'); }, 10);
            }
        }
        function cerrarModalAuth() {
            const modal = document.getElementById('modalAuth');
            const modalContent = document.getElementById('modalAuthContent');
            if(modal) {
                modal.classList.add('opacity-0'); modalContent.classList.add('scale-95');
                setTimeout(() => { modal.classList.add('hidden'); }, 300);
            }
        }
        
        // Cerrar modal al dar clic afuera
        document.getElementById('modalAuth')?.addEventListener('click', function(e) {
            if (e.target === this) cerrarModalAuth();
        });

        // LÓGICA DE AÑADIR AL CARRITO (AJAX + ACTUALIZACIÓN DOM MAGICA)
        const formAddCart = document.getElementById('form-add-cart');
        
        if (formAddCart) {
            formAddCart.addEventListener('submit', function(e) {
                e.preventDefault(); 
                const btnSubmit = document.getElementById('btn-add-cart');
                const originalContent = btnSubmit.innerHTML;
                
                // Calculamos cuánto estamos agregando ahora mismo
                let inputQty = document.getElementById('input-cantidad');
                let qtyAdded = parseInt(inputQty.value);
                let maxActual = parseInt(inputQty.getAttribute('max'));
                let nuevoMaxPermitido = maxActual - qtyAdded;
                
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Añadiendo...';
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
                btnSubmit.disabled = true;

                fetch(this.action, {
                    method: 'POST',
                    headers: { 'X-Fetch-Request': 'true' },
                    body: new FormData(this)
                })
                .then(async response => {
                    if(!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.error || 'Error de servidor.');
                    }
                    return response.text();
                })
                .then(html => {
                    const parser = new DOMParser();
                    const docRecibido = parser.parseFromString(html, 'text/html');

                    // 1. Actualiza el carrito si existe
                    const nuevoCarrito = docRecibido.getElementById('cart-items-container');
                    const nuevoTotal = docRecibido.getElementById('cart-total-price');
                    if (nuevoCarrito) document.getElementById('cart-items-container').innerHTML = nuevoCarrito.innerHTML;
                    if (nuevoTotal) document.getElementById('cart-total-price').innerHTML = nuevoTotal.innerHTML;

                    // 2. Extraer el contador (Badge) exacto que mandó el servidor
                    let badgeActual = document.getElementById('cart-count');
                    let badgeServidor = docRecibido.getElementById('cart-count');
                    
                    if (badgeActual) {
                        if (badgeServidor) {
                            badgeActual.innerText = badgeServidor.innerText;
                        } else {
                            badgeActual.innerText = parseInt(badgeActual.innerText || 0) + qtyAdded;
                        }
                        badgeActual.classList.add('scale-150');
                        setTimeout(() => badgeActual.classList.remove('scale-150'), 300);
                    }

                    animarVueloAlCarrito();

                    btnSubmit.innerHTML = '<i class="fas fa-check"></i> ¡Añadido con éxito!';
                    btnSubmit.classList.replace('bg-pink-400', 'bg-green-500');
                    btnSubmit.classList.replace('hover:bg-pink-500', 'hover:bg-green-600');

                    // 3. MAGIA: Actualizamos el Máximo Permitido en tiempo real
                    setTimeout(() => {
                        if (nuevoMaxPermitido > 0) {
                            inputQty.setAttribute('max', nuevoMaxPermitido);
                            inputQty.value = 1;
                            document.getElementById('span-stock-num').innerText = nuevoMaxPermitido;
                            
                            btnSubmit.innerHTML = originalContent;
                            btnSubmit.classList.replace('bg-green-500', 'bg-pink-400');
                            btnSubmit.classList.replace('hover:bg-green-600', 'hover:bg-pink-500');
                            btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                            btnSubmit.disabled = false;
                        } else {
                            // Si con este clic te acabaste todo el stock... Transformamos el área
                            formAddCart.innerHTML = `
                                <div class="mb-8 p-4 bg-orange-50 border border-orange-100 rounded-xl flex items-center gap-4 text-orange-500">
                                    <i class="fas fa-shopping-basket text-3xl"></i>
                                    <div>
                                        <p class="font-bold text-lg">¡Límite en carrito!</p>
                                        <p class="text-sm">Has añadido todo el stock disponible a tu carrito de compras.</p>
                                    </div>
                                </div>
                            `;
                        }
                    }, 2000);

                }).catch(error => {
                    console.error('Error:', error);
                    btnSubmit.innerHTML = '<i class="fas fa-times-circle"></i> Error al añadir';
                    btnSubmit.classList.replace('bg-pink-400', 'bg-red-500');
                    btnSubmit.classList.replace('hover:bg-pink-500', 'hover:bg-red-600');
                    
                    setTimeout(() => {
                        btnSubmit.innerHTML = originalContent;
                        btnSubmit.classList.replace('bg-red-500', 'bg-pink-400');
                        btnSubmit.classList.replace('hover:bg-red-600', 'hover:bg-pink-500');
                        btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                        btnSubmit.disabled = false;
                    }, 3000);
                });
            });
        }

        function animarVueloAlCarrito() {
            const iconDestino = document.getElementById('cart-icon-desktop');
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
                    imgVoladora.style.top = (rectDestino.top + 10) + 'px';
                    imgVoladora.style.left = (rectDestino.left + 10) + 'px';
                    imgVoladora.style.width = '30px';
                    imgVoladora.style.height = '30px';
                    imgVoladora.style.opacity = '0.3';
                    imgVoladora.style.borderRadius = '50%';
                }, 50);
            });

            setTimeout(() => {
                imgVoladora.remove();
                iconDestino.classList.add('scale-125', 'text-rosa-fuerte');
                setTimeout(() => iconDestino.classList.remove('scale-125', 'text-rosa-fuerte'), 300);
            }, 850);
        }
    </script>
@endsection