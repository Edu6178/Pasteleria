<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pastelería Tulipanes')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'rosa-fuerte': '#E1007E',
                        'rosa-claro': '#FDE2EF',
                        'rosa-hover': '#C1006A',
                        'gris-texto': '#4A4A4A',
                        'fondo-suave': '#FFF5FA',
                    },
                    fontFamily: {
                        'script': ['"Dancing Script"', 'cursive'],
                        'serif': ['"Playfair Display"', 'serif'],
                        'sans': ['"Lato"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans text-gris-texto bg-gray-50 flex flex-col min-h-screen relative">

    <!-- Topbar Rosa -->
    <div class="bg-rosa-fuerte text-white text-sm py-2 px-4 hidden md:block">
        <div class="container mx-auto flex justify-between items-center max-w-7xl">
            <div class="flex space-x-6">
                <span class="flex items-center"><i class="fas fa-phone-alt mr-2 text-rosa-claro"></i> (55) 1234 5678</span>
                <span class="flex items-center"><i class="fas fa-envelope mr-2 text-rosa-claro"></i> pedidos@tulipanes.mx</span>
            </div>
            <div class="flex space-x-4">
                <span class="mr-4">¡Síguenos en nuestras redes!</span>
                <a href="#" class="hover:text-rosa-claro transition"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-rosa-claro transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-rosa-claro transition"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </div>

    <!-- Navegación -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="flex justify-between items-center h-20"> 

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="bg-rosa-claro p-2 rounded-full text-rosa-fuerte group-hover:bg-rosa-fuerte group-hover:text-white transition-all duration-300">
                        <i class="fas fa-cake-candles text-xl"></i>
                    </div>
                    <div>
                        <h1 class="font-serif text-2xl md:text-3xl font-bold text-rosa-fuerte leading-none tracking-tight">Tulipanes</h1>
                    </div>
                </a>

                @php
                    try {
                        $categoriasMenu = \App\Models\Categoria::all();
                        $itemsCarrito = auth()->check() ? \App\Models\Carrito::with('producto')->where('cuenta_id', auth()->id())->get() : collect([]);
                        $cantidadCarrito = $itemsCarrito->sum('cantidad');
                        $totalCarrito = $itemsCarrito->sum(function($item) { return $item->cantidad * ($item->producto->precio ?? 0); });
                    } catch (\Exception $e) {
                        $categoriasMenu = collect([]);
                        $itemsCarrito = collect([]);
                        $cantidadCarrito = 0;
                        $totalCarrito = 0;
                    }
                @endphp

                <!-- Menú Desktop -->
                <div class="hidden md:flex items-center space-x-8 h-full">
                    <div class="flex space-x-6 font-semibold text-sm uppercase tracking-wide text-gray-600 h-full items-center">
                        <a href="{{ route('home') }}" class="hover:text-rosa-fuerte transition duration-300">Inicio</a>
                        
                        <div class="relative group h-full flex items-center">
                            <a href="{{ route('productos') }}" class="hover:text-rosa-fuerte transition duration-300 flex items-center gap-1 cursor-pointer">
                                Productos <i class="fas fa-chevron-down text-[10px] mt-0.5"></i>
                            </a>
                            
                            <div class="absolute top-full left-0 w-56 bg-white border border-gray-100 shadow-xl rounded-b-xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform origin-top group-hover:scale-100 scale-95">
                                <div class="w-full h-1 bg-rosa-fuerte"></div>
                                <a href="{{ route('productos') }}" class="block px-5 py-3 text-sm text-rosa-fuerte font-black border-b border-gray-50 hover:bg-rosa-claro transition-colors">
                                    Ver Todo el Catálogo
                                </a>
                                @foreach($categoriasMenu as $cat)
                                    <a href="{{ route('productos', ['categoria' => $cat->id]) }}" class="block px-5 py-3 text-sm text-gray-600 hover:bg-rosa-claro hover:text-rosa-fuerte border-b border-gray-50 transition-colors font-medium">
                                        {{ $cat->nombre_c ?? $cat->tipo_categoria ?? $cat->nombre ?? 'Categoría' }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ request()->routeIs('home') ? '#nosotros' : route('home') . '#nosotros' }}" class="hover:text-rosa-fuerte transition duration-300">Nosotros</a>
                        <a href="#footer" class="hover:text-rosa-fuerte transition duration-300">Contacto</a>
                    </div>

                    <!-- Zona de Usuario y Carrito -->
                    <div class="flex items-center space-x-4 pl-6 border-l border-gray-200">
                        @auth
                            @php
                                $rolGlobal = strtolower(auth()->user()->rol->nombre_rol ?? '');
                            @endphp
                            
                            @if($rolGlobal === 'cliente')
                                <!-- ICONO DE CANASTA CON ANIMACIÓN (SOLO CLIENTES) -->
                                <button onclick="toggleCartDrawer()" class="relative p-2 text-gray-600 hover:text-rosa-fuerte transition duration-300" id="cart-icon-desktop">
                                    <i class="fas fa-shopping-basket text-2xl"></i>
                                    <span id="cart-count" class="absolute top-0 right-0 bg-rosa-fuerte text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-black border-2 border-white shadow-sm transform transition-transform duration-300">
                                        {{ $cantidadCarrito }}
                                    </span>
                                </button>
                            @endif

                            <a href="{{ route('dashboard') }}" class="text-sm font-bold bg-rosa-claro text-rosa-fuerte px-5 py-2.5 rounded-full hover:bg-rosa-fuerte hover:text-white transition shadow-sm flex items-center gap-2 border border-pink-100">
                                <i class="fas fa-user-circle"></i> Panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-rosa-fuerte transition px-3 py-2">Ingresar</a>
                            <a href="{{ route('register') }}" class="text-sm font-bold bg-rosa-fuerte text-white px-5 py-2.5 rounded-full hover:bg-rosa-hover transition shadow-md">
                                Registro
                            </a>
                        @endauth
                    </div>
                </div>

                <button id="mobile-menu-btn" class="md:hidden text-rosa-fuerte text-2xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Menú Móvil -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t absolute w-full shadow-2xl z-50 max-h-[80vh] overflow-y-auto">
            <a href="{{ route('home') }}" class="block py-4 px-6 text-gray-800 font-bold border-b border-gray-50">Inicio</a>
            
            <button id="mobile-productos-btn" class="w-full flex justify-between items-center py-4 px-6 text-gray-800 font-bold border-b border-gray-50 focus:outline-none">
                <span>Productos</span>
                <i class="fas fa-chevron-down text-xs transition-transform" id="mobile-chevron"></i>
            </button>
            <div id="mobile-productos-menu" class="hidden bg-gray-50 border-b border-gray-100">
                <a href="{{ route('productos') }}" class="block py-3 px-10 text-sm text-rosa-fuerte font-black border-b border-gray-200">Ver Todo el Catálogo</a>
                @foreach($categoriasMenu as $cat)
                    <a href="{{ route('productos', ['categoria' => $cat->id]) }}" class="block py-3 px-10 text-sm text-gray-600 hover:text-rosa-fuerte border-b border-gray-200">
                        {{ $cat->nombre_c ?? $cat->tipo_categoria ?? $cat->nombre ?? 'Categoría' }}
                    </a>
                @endforeach
            </div>

            <a href="{{ request()->routeIs('home') ? '#nosotros' : route('home') . '#nosotros' }}" class="block py-4 px-6 text-gray-600 hover:bg-rosa-claro border-b border-gray-50">Nosotros</a>
            <a href="#footer" class="block py-4 px-6 text-gray-600 hover:bg-rosa-claro border-b border-gray-50">Contacto</a>
            
            <div class="p-6 flex flex-col gap-3 bg-gray-50">
                @auth
                    @php
                        $rolGlobalMobile = strtolower(auth()->user()->rol->nombre_rol ?? '');
                    @endphp
                    @if($rolGlobalMobile === 'cliente')
                        <button onclick="toggleCartDrawer(); document.getElementById('mobile-menu').classList.add('hidden');" class="w-full text-center py-3 border-2 border-rosa-fuerte text-rosa-fuerte font-bold rounded-full flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-basket"></i> Ver mi canasta ({{ $cantidadCarrito }})
                        </button>
                    @endif
                    <a href="{{ route('dashboard') }}" class="w-full text-center py-3 bg-rosa-fuerte text-white font-bold rounded-full">Ir a mi Panel</a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-3 text-rosa-fuerte font-bold border-2 border-rosa-fuerte rounded-full">Ingresar</a>
                    <a href="{{ route('register') }}" class="w-full text-center py-3 bg-rosa-fuerte text-white font-bold rounded-full">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- ============================================================== -->
    <!-- PANEL LATERAL (MINI CARRITO) -->
    <!-- ============================================================== -->
    @auth
    @if(strtolower(auth()->user()->rol->nombre_rol ?? '') === 'cliente')
    <div id="cart-drawer" class="fixed inset-0 z-[60] hidden">
        <!-- Fondo oscuro difuminado -->
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity opacity-0" id="cart-overlay" onclick="toggleCartDrawer()"></div>
        
        <!-- Panel Deslizable -->
        <div class="absolute top-0 right-0 w-full max-w-md h-full bg-white shadow-2xl transform translate-x-full transition-transform duration-500 ease-in-out flex flex-col" id="cart-content">
            
            <!-- Encabezado del carrito -->
            <div class="px-6 py-5 border-b border-pink-50 flex justify-between items-center bg-fondo-suave">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-rosa-fuerte">
                        <i class="fas fa-shopping-basket text-lg"></i>
                    </div>
                    <h2 class="font-serif text-2xl font-bold text-gray-800">Tu Canasta</h2>
                </div>
                <button onclick="toggleCartDrawer()" class="text-gray-400 hover:text-rosa-fuerte bg-white w-8 h-8 rounded-full shadow-sm flex items-center justify-center transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Lista de Productos en el Carrito -->
            <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-white" id="cart-items-container">
                @forelse($itemsCarrito as $item)
                    <div class="flex gap-4 p-3 bg-gray-50 rounded-2xl border border-gray-100">
                        <div class="w-20 h-20 rounded-xl overflow-hidden bg-white shrink-0">
                            @if($item->producto && $item->producto->foto)
                                <img src="{{ asset('storage/' . $item->producto->foto) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center"><i class="fas fa-cake text-gray-300 text-2xl"></i></div>
                            @endif
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="font-bold text-gray-800 text-sm line-clamp-1">{{ $item->producto->nombre_p ?? 'Producto' }}</h4>
                            <p class="text-xs text-gray-400 mb-2">Cantidad: <span class="font-bold text-gray-600">{{ $item->cantidad }}</span></p>
                            <p class="font-black text-rosa-fuerte text-sm">${{ number_format(($item->producto->precio ?? 0) * $item->cantidad, 2) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-50 py-10" id="empty-cart-msg">
                        <i class="fas fa-shopping-basket text-6xl text-gray-300 mb-4"></i>
                        <p class="font-bold text-gray-600">Tu canasta está vacía</p>
                        <p class="text-sm text-gray-400">¡Agrega algunos pasteles deliciosos!</p>
                    </div>
                @endforelse
            </div>

            <!-- Total y Botón de Cobro -->
            <div class="p-6 bg-white border-t border-pink-100 shadow-[0_-10px_20px_rgba(0,0,0,0.02)]">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-gray-500 font-bold uppercase tracking-widest text-xs">Total Estimado</span>
                    <span class="font-black text-2xl text-gray-800" id="cart-total-price">${{ number_format($totalCarrito, 2) }}</span>
                </div>
                <!-- IMPORTANTE: Aquí debes poner la ruta a donde finaliza la compra tu cliente -->
                <a href="{{ route('cliente.carrito') ?? '#' }}" class="w-full block text-center bg-rosa-fuerte text-white font-bold py-4 rounded-xl shadow-lg shadow-pink-200 hover:bg-rosa-hover transition-colors tracking-widest uppercase text-sm">
                    Finalizar Compra <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
    @endif
    @endauth

    <!-- CONTENIDO -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="footer" class="bg-gray-900 text-white pt-16 pb-8 border-t-8 border-rosa-fuerte mt-auto">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-cake-candles text-3xl text-rosa-fuerte"></i>
                        <h2 class="font-serif text-2xl font-bold text-white">Tulipanes</h2>
                    </div>
                    <p class="text-gray-400 mb-6 text-sm leading-relaxed">
                        La pastelería de tradición familiar dedicada a endulzar los momentos más importantes de tu vida con calidad premium.
                    </p>
                </div>
                <div>
                    <h4 class="font-serif text-xl font-bold mb-6 text-white border-b border-gray-700 pb-2 inline-block">Enlaces</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-rosa-fuerte transition"><i class="fas fa-chevron-right text-xs mr-2 text-rosa-fuerte"></i> Inicio</a></li>
                        <li><a href="{{ route('productos') }}" class="hover:text-rosa-fuerte transition"><i class="fas fa-chevron-right text-xs mr-2 text-rosa-fuerte"></i> Productos</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-rosa-fuerte transition"><i class="fas fa-chevron-right text-xs mr-2 text-rosa-fuerte"></i> Iniciar Sesión</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-serif text-xl font-bold mb-6 text-white border-b border-gray-700 pb-2 inline-block">Horarios</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex justify-between border-b border-gray-800 pb-2"><span>Lun - Vie:</span><span class="text-white">8:00 AM - 9:00 PM</span></li>
                        <li class="flex justify-between border-b border-gray-800 pb-2"><span>Sábados:</span><span class="text-white">8:00 AM - 8:00 PM</span></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-serif text-xl font-bold mb-6 text-white border-b border-gray-700 pb-2 inline-block">Contacto</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-center gap-3"><i class="fas fa-phone-alt text-rosa-fuerte"></i><span>(55) 1234 - 5678</span></li>
                        <li class="flex items-center gap-3"><i class="fab fa-whatsapp text-rosa-fuerte text-lg"></i><span>(55) 8765 - 4321</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts Generales -->
    <script>
        // Menú Móvil
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) { btn.addEventListener('click', () => { menu.classList.toggle('hidden'); }); }

        const prodBtn = document.getElementById('mobile-productos-btn');
        const prodMenu = document.getElementById('mobile-productos-menu');
        const chevron = document.getElementById('mobile-chevron');
        if (prodBtn && prodMenu) {
            prodBtn.addEventListener('click', () => {
                prodMenu.classList.toggle('hidden');
                chevron.classList.toggle('rotate-180');
            });
        }

        // --- LÓGICA DEL CARRITO LATERAL ---
        function toggleCartDrawer() {
            const drawer = document.getElementById('cart-drawer');
            const overlay = document.getElementById('cart-overlay');
            const content = document.getElementById('cart-content');

            if (drawer.classList.contains('hidden')) {
                // Abrir
                drawer.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                    content.classList.remove('translate-x-full');
                }, 10);
            } else {
                // Cerrar
                overlay.classList.add('opacity-0');
                content.classList.add('translate-x-full');
                setTimeout(() => {
                    drawer.classList.add('hidden');
                }, 500);
            }
        }
    </script>
</body>
</html>