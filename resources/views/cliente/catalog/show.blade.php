@extends('layouts.panel')

@section('title', $producto->nombre_p . ' - Tulipanes')

@section('content')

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
    @endphp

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

            <!-- Información y Compra -->
            <div class="w-full md:w-1/2 mt-8 md:mt-0 flex flex-col justify-center">
                <h1 class="font-serif text-3xl md:text-4xl font-bold text-gray-800 mb-2">{{ $producto->nombre_p }}</h1>

                <div class="flex items-center gap-4 mb-6">
                    <p class="text-3xl font-black text-rosa-fuerte">${{ number_format($producto->precio, 2) }}</p>
                    <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">(Impuesto incluido)</span>
                </div>

                <div class="bg-fondo-suave/50 rounded-2xl p-6 border border-pink-50 mb-8">
                    <p class="text-gray-600 leading-relaxed italic text-sm">
                        {{ $producto->descripcion ?? 'Si estás buscando un producto que sorprenda desde el primer momento, esta es la elección perfecta.' }}
                    </p>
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

                @php
                    $rolActual = auth()->check() ? strtolower(auth()->user()->rol->nombre_rol ?? '') : 'invitado';
                @endphp

                @if($rolActual === 'admin' || $rolActual === 'administrador')
                    <!-- MODO ADMIN -->
                    <div class="bg-gray-900 text-white p-6 rounded-2xl mb-8 shadow-xl border-t-4 border-rosa-fuerte relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex items-center gap-3 mb-4 border-b border-gray-700 pb-4">
                                <div class="w-10 h-10 bg-rosa-fuerte rounded-full flex items-center justify-center text-white shadow-md">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg leading-none">Vista Pública - Modo Admin</h3>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                                <div class="bg-gray-800 p-3 rounded-xl border border-gray-700">
                                    <span class="text-gray-400 block text-[10px] uppercase tracking-widest font-bold">Stock BD</span>
                                    <span class="font-black text-white text-lg {{ $producto->stock <= 0 ? 'text-red-400' : '' }}">{{ $producto->stock }} <span class="text-xs font-normal">uds</span></span>
                                </div>
                            </div>
                            <a href="{{ route('admin.productos.index') }}" class="flex items-center justify-center gap-2 w-full bg-white text-gray-900 hover:bg-rosa-fuerte hover:text-white font-bold py-3 rounded-xl transition-all shadow-md">
                                <i class="fas fa-edit"></i> Editar en Panel
                            </a>
                        </div>
                    </div>
                @elseif($stockRealDisponible > 0)
                    @auth
                        <!-- FORMULARIO DE COMPRA (CON LÍMITE REAL) -->
                        <form id="form-add-cart" action="{{ route('cliente.carrito.agregar', $producto->id) }}" method="POST" class="mb-8">
                            @csrf
                            <div class="flex flex-wrap gap-4 items-center">
                                <div class="flex items-center border border-gray-300 rounded-lg h-12 relative">
                                    <button type="button" onclick="restarCantidad()" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold">-</button>
                                    <input type="number" name="cantidad" id="input-cantidad" value="1" min="1" max="{{ $stockRealDisponible }}" class="w-12 text-center font-bold text-gray-800 focus:outline-none bg-transparent" readonly>
                                    <button type="button" onclick="sumarCantidad()" class="px-4 text-gray-500 hover:text-rosa-fuerte font-bold">+</button>
                                </div>
                                <button type="submit" id="btn-add-cart" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-colors tracking-widest text-sm uppercase flex justify-center items-center gap-2 shadow-md">
                                    <i class="fas fa-shopping-basket"></i> Añadir al carrito
                                </button>
                            </div>
                            <p id="stock-mensaje" class="text-xs font-bold text-green-600 mt-3 transition-colors duration-300">
                                <i class="fas fa-check-circle mr-1"></i> Puedes añadir: <span id="span-stock-num">{{ $stockRealDisponible }}</span> unidades máximo.
                            </p>
                        </form>
                    @else
                        <!-- INVITADO -->
                        <div class="mb-8">
                            <div class="flex flex-wrap gap-4 items-center">
                                <div class="flex items-center border border-gray-300 rounded-lg h-12 opacity-50 cursor-not-allowed bg-gray-50">
                                    <button type="button" class="px-4 text-gray-400 font-bold" disabled>-</button>
                                    <input type="text" value="1" disabled class="w-12 text-center font-bold text-gray-400 bg-transparent">
                                    <button type="button" class="px-4 text-gray-400 font-bold" disabled>+</button>
                                </div>
                                <button type="button" onclick="abrirModalAuth()" class="flex-1 bg-pink-400 text-white font-bold py-3 px-6 rounded-lg hover:bg-pink-500 transition-colors tracking-widest text-sm uppercase flex items-center justify-center gap-2 shadow-md">
                                    <i class="fas fa-lock text-xs"></i> Añadir al carrito
                                </button>
                            </div>
                            <p class="text-xs font-bold text-green-600 mt-3">
                                <i class="fas fa-check-circle mr-1"></i> Stock disponible: {{ $producto->stock }} unidades
                            </p>
                        </div>
                    @endauth
                @elseif($producto->stock > 0 && $stockRealDisponible <= 0)
                    <!-- HAY STOCK EN LA TIENDA, PERO EL CLIENTE YA LO ACAPARÓ EN SU CARRITO -->
                    <div class="mb-8 p-4 bg-orange-50 border border-orange-100 rounded-xl flex items-center gap-4 text-orange-500">
                        <i class="fas fa-shopping-basket text-3xl"></i>
                        <div>
                            <p class="font-bold text-lg">¡Límite en carrito!</p>
                            <p class="text-sm">Ya tienes las {{ $producto->stock }} unidades disponibles apartadas en tu carrito de compras.</p>
                        </div>
                    </div>
                @else
                    <!-- AGOTADO -->
                    <div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-xl flex items-center gap-4 text-red-500">
                        <i class="fas fa-exclamation-circle text-3xl"></i>
                        <div>
                            <p class="font-bold text-lg">¡Producto Agotado!</p>
                            <p class="text-sm">Por el momento no tenemos existencias, pero vuelve pronto.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- SCRIPT DE MAGIA -->
    <script>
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

        // LÓGICA DE CANTIDAD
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

        // ========================================================
        // AQUÍ ESTÁ LA CORRECCIÓN DEL CARRITO (MAGIA DE LÍMITE Y CONTADOR)
        // ========================================================
        const formAddCart = document.getElementById('form-add-cart');

        if (formAddCart) {
            formAddCart.addEventListener('submit', function(e) {
                e.preventDefault();
                const btnSubmit = document.getElementById('btn-add-cart');
                const originalContent = btnSubmit.innerHTML;

                // Calculamos cuánto estamos agregando
                let inputQty = document.getElementById('input-cantidad');
                let qtyAdded = parseInt(inputQty.value);
                let maxActual = parseInt(inputQty.getAttribute('max'));
                let nuevoMaxPermitido = maxActual - qtyAdded;

                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
                btnSubmit.disabled = true;

                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-Fetch-Request': 'true'
                    },
                    body: new FormData(this)
                })
                    .then(async response => {
                        // Si el servidor (ClienteController) nos frena por stock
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

                        if (nuevoCarrito && nuevoTotal) {
                            document.getElementById('cart-items-container').innerHTML = nuevoCarrito.innerHTML;
                            document.getElementById('cart-total-price').innerHTML = nuevoTotal.innerHTML;
                        }

                        // 2. Extraer el contador (Badge) exacto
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

                        // 3. Botón de éxito
                        btnSubmit.innerHTML = '<i class="fas fa-check"></i> ¡Añadido con éxito!';
                        btnSubmit.classList.replace('bg-pink-400', 'bg-green-500');
                        btnSubmit.classList.replace('hover:bg-pink-500', 'hover:bg-green-600');

                        // 4. Actualización del límite en tiempo real sin recargar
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
                                // Cambiamos el formulario entero por el mensaje naranja de advertencia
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

                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // BOTÓN ROJO DE ERROR
                        btnSubmit.innerHTML = '<i class="fas fa-times-circle"></i> No hay suficiente Stock';
                        btnSubmit.classList.replace('bg-pink-400', 'bg-red-500');
                        btnSubmit.classList.replace('hover:bg-pink-500', 'hover:bg-red-600');

                        let mensaje = document.getElementById('stock-mensaje');
                        mensaje.innerHTML = `<i class="fas fa-exclamation-triangle mr-1"></i> ${error.message}`;
                        mensaje.className = "text-xs font-bold text-red-600 mt-3 transition-colors duration-300 scale-105 transform inline-block";

                        setTimeout(() => {
                            btnSubmit.innerHTML = originalContent;
                            btnSubmit.classList.replace('bg-red-500', 'bg-pink-400');
                            btnSubmit.classList.replace('hover:bg-red-600', 'hover:bg-pink-500');
                            btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
                            btnSubmit.disabled = false;
                            mensaje.classList.remove('scale-105', 'transform');
                        }, 4000);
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
