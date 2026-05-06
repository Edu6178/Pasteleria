@extends('layouts.app')

@section('title', 'Catálogo de Productos - Tulipanes')

@section('content')

    <!-- ESTILOS PARA EL CARRUSEL INFINITO -->
    <style>
        @keyframes scroll-infinite {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-scroll-infinite {
            /* 40 segundos de duración, lineal para que no acelere/frene, e infinito */
            animation: scroll-infinite 40s linear infinite;
        }
        /* Pausa la animación si el usuario pasa el mouse por encima (opcional pero genial) */
        .animate-scroll-infinite:hover {
            animation-play-state: paused;
        }
    </style>

    <!-- HEADER ANIMADO CON CARRUSEL DE PASTELES -->
    <div class="relative bg-rosa-fuerte py-24 overflow-hidden flex items-center justify-center min-h-[350px]">
        
        <!-- Carrusel Fotográfico (Capa de Fondo) -->
        <div class="absolute inset-0 z-0 flex items-center justify-center opacity-40 transform -rotate-3 scale-[1.15]">
            <div class="flex w-max animate-scroll-infinite">
                
                @php
                    // Si hay pocos pasteles, los clonamos varias veces para que el carrusel sea lo bastante largo
                    $carruselProductos = $productos;
                    if($productos->count() > 0 && $productos->count() < 8) {
                        $carruselProductos = $productos->concat($productos)->concat($productos)->concat($productos);
                    }
                @endphp

                <!-- BLOQUE 1 (Primera Mitad) -->
                <div class="flex gap-4 pr-4">
                    @forelse($carruselProductos as $prod)
                        <img src="{{ $prod->foto ? asset('storage/' . $prod->foto) : 'https://via.placeholder.com/300x300' }}" alt="Pastel" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                    @empty
                        <!-- Imágenes de respaldo en caso de que aún no tengas productos subidos -->
                        <img src="https://images.unsplash.com/photo-1559620192-032c4bc4674e?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                    @endforelse
                </div>

                <!-- BLOQUE 2 (Clon exacto para engañar al ojo y hacer el loop infinito) -->
                <div class="flex gap-4 pr-4">
                    @forelse($carruselProductos as $prod)
                        <img src="{{ $prod->foto ? asset('storage/' . $prod->foto) : 'https://via.placeholder.com/300x300' }}" alt="Pastel" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                    @empty
                        <img src="https://images.unsplash.com/photo-1559620192-032c4bc4674e?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                        <img src="https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=300" class="w-48 h-48 md:w-56 md:h-56 object-cover rounded-2xl shadow-xl border-4 border-white/20">
                    @endforelse
                </div>
                
            </div>
        </div>

        <!-- Capa superpuesta para oscurecer el fondo y que las letras blancas resalten perfecto -->
        <div class="absolute inset-0 z-10 bg-gradient-to-r from-rosa-fuerte/95 via-rosa-fuerte/70 to-rosa-fuerte/95"></div>

        <!-- Contenido principal centrado -->
        <div class="container mx-auto px-4 max-w-7xl text-center relative z-20">
            <h1 class="font-serif text-5xl md:text-7xl font-bold uppercase tracking-widest mb-4 anime-header-title opacity-0 inline-block text-white" style="text-shadow: 0 4px 15px rgba(0,0,0,0.3);">
                Catálogo Tulipanes
            </h1>
            <p class="text-white text-xl md:text-2xl font-light tracking-wide anime-header-subtitle opacity-0 drop-shadow-md">
                Descubre el sabor de tus mejores momentos.
            </p>
        </div>
    </div>

    <!-- MENSAJES DE ALERTA -->
    <div class="container mx-auto px-4 max-w-7xl mt-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-200 text-red-700 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-times-circle text-xl"></i>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <div class="bg-white py-12 min-h-screen">
        <div class="container mx-auto px-4 max-w-7xl">
            
            <!-- BARRA DE FILTROS ANIMADA -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 pb-4 border-b border-gray-100 anime-filter-bar opacity-0">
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

            <!-- GRID DE PRODUCTOS ANIMADO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 anime-grid-container">
                @forelse($productos as $prod)
                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-2xl transition-all duration-500 group relative flex flex-col anime-product-card opacity-0">
                        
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
                            
                            <!-- BOTONERA INFERIOR (Con Lógica de Roles) -->
                            <div class="flex justify-between items-end border-t border-gray-50 pt-4 mt-auto gap-2">
                                <div>
                                    <span class="text-[10px] text-gray-400 block mb-0.5 uppercase tracking-wider font-bold">Desde</span>
                                    <span class="font-black text-xl text-gray-800">${{ number_format($prod->precio, 2) }}</span>
                                </div>
                                
                                @php
                                    // Comprobamos el rol del usuario que está viendo el catálogo
                                    $rolCat = auth()->check() ? strtolower(auth()->user()->rol->nombre_rol ?? '') : 'invitado';
                                @endphp

                                <div class="flex gap-2">
                                    <!-- Botón de Ver Detalles (Siempre visible) -->
                                    <a href="{{ route('producto.detalle', $prod->id) }}" class="w-10 h-10 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200 transition-colors shadow-sm" title="Ver Detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- Lógica del Botón de Acción -->
                                    @if($rolCat === 'admin' || $rolCat === 'administrador' || $rolCat === 'empleado')
                                        <!-- Personal de la tienda -->
                                        <div class="w-10 h-10 rounded-full bg-gray-800 text-white flex items-center justify-center shadow-sm cursor-not-allowed" title="El personal no puede comprar">
                                            <i class="fas fa-user-shield text-xs"></i>
                                        </div>
                                    @elseif($rolCat === 'cliente')
                                        <!-- Cliente logueado -->
                                        @if($prod->stock > 0)
                                            <form action="{{ route('cliente.carrito.agregar', $prod->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="cantidad" value="1">
                                                <button type="submit" class="w-10 h-10 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center hover:bg-rosa-fuerte hover:text-white transition-colors shadow-sm" title="Añadir 1 al carrito">
                                                    <i class="fas fa-shopping-bag"></i>
                                                </button>
                                            </form>
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center cursor-not-allowed shadow-sm" title="Agotado">
                                                <i class="fas fa-times"></i>
                                            </div>
                                        @endif
                                    @else
                                        <!-- Visitante -->
                                        <button onclick="abrirModalAuth()" type="button" class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center hover:bg-rosa-fuerte hover:text-white transition-colors shadow-sm" title="Inicia sesión para comprar">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center anime-empty-state opacity-0">
                        <i class="fas fa-cookie-bite text-6xl text-pink-200 mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-800">No hay productos disponibles</h3>
                        <p class="text-gray-500 mt-2">Prueba seleccionando otra categoría en el menú superior.</p>
                    </div>
                @endforelse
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
                <p class="text-gray-600 mb-8">Tienes que registrarte o iniciar sesión para poder añadir este producto a tu canasta.</p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('login') }}" class="w-full bg-rosa-fuerte text-white font-bold py-3 rounded-xl hover:bg-pink-600 transition-colors shadow-lg shadow-pink-200">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="w-full bg-white border-2 border-rosa-fuerte text-rosa-fuerte font-bold py-3 rounded-xl hover:bg-rosa-claro transition-colors">Crear Cuenta Nueva</a>
                </div>
            </div>
        </div>
    </div>
    @endguest

    <!-- LIBRERÍA ANIME.JS Y SCRIPT DE MAGIA -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script>
        // Lógica del Modal para Invitados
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
        
        document.getElementById('modalAuth')?.addEventListener('click', function(e) {
            if (e.target === this) cerrarModalAuth();
        });

        // Animaciones de la Página
        document.addEventListener('DOMContentLoaded', () => {
            
            // 1. ANIMACIÓN DEL HEADER (Se activa de inmediato)
            anime({
                targets: '.anime-header-title',
                translateY: [-50, 0], // Cae desde arriba
                scale: [0.9, 1],
                opacity: [0, 1],
                easing: 'easeOutElastic(1, .6)', // Rebote suave
                duration: 1500,
                delay: 200
            });

            anime({
                targets: '.anime-header-subtitle',
                translateY: [20, 0], // Sube desde abajo
                opacity: [0, 1],
                easing: 'easeOutExpo',
                duration: 1200,
                delay: 600 // Espera a que baje el título
            });

            // 2. ANIMACIÓN DE LOS FILTROS
            anime({
                targets: '.anime-filter-bar',
                translateX: [-30, 0], // Se desliza desde la izquierda
                opacity: [0, 1],
                easing: 'easeOutExpo',
                duration: 1200,
                delay: 800
            });

            // 3. INTERSECTION OBSERVER PARA LAS TARJETAS (Al hacer scroll)
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        
                        // Si hay pasteles, los mostramos en cascada
                        if (entry.target.classList.contains('anime-grid-container')) {
                            anime({
                                targets: '.anime-product-card',
                                translateY: [50, 0],
                                opacity: [0, 1],
                                delay: anime.stagger(100), // Este stagger hace que aparezcan UNO POR UNO (Cascada)
                                easing: 'easeOutBack', // Rebote hacia arriba
                                duration: 800
                            });
                            obs.unobserve(entry.target);
                        }

                        // Animación por si no hay productos (Estado vacío)
                        if (entry.target.classList.contains('anime-empty-state')) {
                            anime({
                                targets: '.anime-empty-state',
                                scale: [0.8, 1],
                                opacity: [0, 1],
                                easing: 'easeOutElastic(1, .6)',
                                duration: 1500
                            });
                            obs.unobserve(entry.target);
                        }
                    }
                });
            }, { threshold: 0.1 });

            // Asignamos el observador al contenedor de las tarjetas y al estado vacío
            const contenedores = document.querySelectorAll('.anime-grid-container, .anime-empty-state');
            contenedores.forEach(el => observer.observe(el));
        });
    </script>

@endsection