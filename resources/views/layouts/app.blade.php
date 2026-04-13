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
<body class="font-sans text-gris-texto bg-gray-50 flex flex-col min-h-screen">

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
    <nav class="bg-white shadow-sm sticky top-0 z-50">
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

                <!-- CONSULTA A LA BASE DE DATOS PARA EL MENÚ -->
                @php
                    // Usamos try/catch por si la tabla está vacía o hay un error de conexión no rompa la página
                    try {
                        $categoriasMenu = \App\Models\Categoria::all();
                    } catch (\Exception $e) {
                        $categoriasMenu = collect([]);
                    }
                @endphp

                <!-- Menú Desktop -->
                <div class="hidden md:flex items-center space-x-8 h-full">
                    <div class="flex space-x-6 font-semibold text-sm uppercase tracking-wide text-gray-600 h-full items-center">
                        <a href="{{ route('home') }}" class="hover:text-rosa-fuerte transition duration-300">Inicio</a>
                        
                        <!-- DROPDOWN DE PRODUCTOS -->
                        <div class="relative group h-full flex items-center">
                            <a href="{{ route('productos') }}" class="hover:text-rosa-fuerte transition duration-300 flex items-center gap-1 cursor-pointer">
                                Productos <i class="fas fa-chevron-down text-[10px] mt-0.5"></i>
                            </a>
                            
                            <!-- Caja Desplegable -->
                            <div class="absolute top-full left-0 w-56 bg-white border border-gray-100 shadow-xl rounded-b-xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform origin-top group-hover:scale-100 scale-95">
                                <div class="w-full h-1 bg-rosa-fuerte"></div>
                                <a href="{{ route('productos') }}" class="block px-5 py-3 text-sm text-rosa-fuerte font-black border-b border-gray-50 hover:bg-rosa-claro transition-colors">
                                    Ver Todo el Catálogo
                                </a>
                                
                                <!-- AQUI ESTÁ LA CORRECCIÓN: Buscamos el nombre correcto de la columna -->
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

                    <!-- Botones de Autenticación -->
                    <div class="flex items-center space-x-3 pl-6 border-l border-gray-200">
                        @auth
                            <a href="{{ auth()->user()->rol->nombre_rol === 'Cliente' ? route('cliente.dashboard') : route('dashboard') }}" class="text-sm font-bold bg-rosa-fuerte text-white px-5 py-2.5 rounded-full hover:bg-rosa-hover transition shadow-md flex items-center gap-2">
                                <i class="fas fa-user-circle"></i> Mi Panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-rosa-fuerte transition px-3 py-2">Ingresar</a>
                            <a href="{{ route('register') }}" class="text-sm font-bold bg-rosa-fuerte text-white px-5 py-2.5 rounded-full hover:bg-rosa-hover transition shadow-md">
                                Registro
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Botón Menú Móvil -->
                <button id="mobile-menu-btn" class="md:hidden text-rosa-fuerte text-2xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Menú Móvil -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t absolute w-full shadow-2xl z-50 max-h-[80vh] overflow-y-auto">
            <a href="{{ route('home') }}" class="block py-4 px-6 text-gray-800 font-bold border-b border-gray-50">Inicio</a>
            
            <!-- Acordeón Productos Móvil -->
            <button id="mobile-productos-btn" class="w-full flex justify-between items-center py-4 px-6 text-gray-800 font-bold border-b border-gray-50 focus:outline-none">
                <span>Productos</span>
                <i class="fas fa-chevron-down text-xs transition-transform" id="mobile-chevron"></i>
            </button>
            <div id="mobile-productos-menu" class="hidden bg-gray-50 border-b border-gray-100">
                <a href="{{ route('productos') }}" class="block py-3 px-10 text-sm text-rosa-fuerte font-black border-b border-gray-200">Ver Todo el Catálogo</a>
                
                <!-- AQUI TAMBIÉN SE APLICA LA CORRECCIÓN -->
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
                    <a href="{{ auth()->user()->rol->nombre_rol === 'Cliente' ? route('cliente.dashboard') : route('dashboard') }}" class="w-full text-center py-3 bg-rosa-fuerte text-white font-bold rounded-full">Ir a mi Panel</a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-3 text-rosa-fuerte font-bold border-2 border-rosa-fuerte rounded-full">Ingresar</a>
                    <a href="{{ route('register') }}" class="w-full text-center py-3 bg-rosa-fuerte text-white font-bold rounded-full">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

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

    <!-- Scripts -->
    <script>
        // Menú Móvil Principal
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        // Acordeón de Productos Móvil
        const prodBtn = document.getElementById('mobile-productos-btn');
        const prodMenu = document.getElementById('mobile-productos-menu');
        const chevron = document.getElementById('mobile-chevron');

        if (prodBtn && prodMenu) {
            prodBtn.addEventListener('click', () => {
                prodMenu.classList.toggle('hidden');
                chevron.classList.toggle('rotate-180');
            });
        }
    </script>
</body>
</html>