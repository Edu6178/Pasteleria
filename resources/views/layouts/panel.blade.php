<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel - Tulipanes')</title>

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
<body class="bg-fondo-suave font-sans text-gray-700 antialiased flex h-screen overflow-hidden">

<!-- Carga el sidebar dependiendo del rol -->
@php
    $rol = trim(strtolower(Auth::user()->rol->nombre_rol ?? ''));
@endphp

@if($rol === 'admin' || $rol === 'administrador')
    @include('admin.partials.sidebar')
@elseif($rol === 'empleado')
    @include('empleado.partials.sidebar')
@else
    @include('cliente.partials.sidebar')
@endif

<!-- Contenedor Principal -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">

    <!-- Topbar (Cabecera Superior) -->
    <header class="h-24 bg-white border-b border-pink-100 flex items-center justify-between px-8 z-10 shrink-0 shadow-sm">
        <div class="flex flex-col">
            <span class="font-script text-3xl text-rosa-fuerte leading-none">¡Hola, {{ explode(' ', Auth::user()->persona->nombre ?? Auth::user()->username)[0] }}!</span>
            <span class="text-xs text-gray-400 font-bold tracking-widest uppercase mt-1">Bienvenido(a) a tu espacio</span>
        </div>

        <!-- ============================================================== -->
        <!-- REEMPLAZO EXACTO DE TU CAPTURA DE PANTALLA (100% FUNCIONAL)    -->
        <!-- ============================================================== -->
        <div class="flex items-center gap-6">

            <!-- Botón Ir a la tienda -->
            <a href="{{ route('home') }}" class="hidden md:flex items-center gap-2 text-rosa-fuerte font-bold hover:text-rosa-hover transition-colors text-lg">
                <i class="fas fa-store"></i> Ir a la tienda
            </a>

            <!-- Línea Divisoria Rosada -->
            <div class="hidden md:block h-8 w-px bg-pink-200"></div>

            <!-- Perfil con Menú Desplegable -->
            <div class="relative group cursor-pointer">

                <!-- Información visible (Nombre, Rol y Círculo) -->
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-lg font-bold text-gray-800 leading-none group-hover:text-rosa-fuerte transition-colors">
                            {{ explode(' ', Auth::user()->persona->nombre ?? Auth::user()->username)[0] }}
                        </p>
                        <p class="text-sm text-rosa-fuerte capitalize mt-1">{{ $rol }}</p>
                    </div>

                    <!-- Avatar (Muestra foto si existe, si no, genera las iniciales como "OL") -->
                    <div class="w-12 h-12 rounded-full overflow-hidden shadow-sm bg-rosa-fuerte flex items-center justify-center text-white font-sans text-xl tracking-wide group-hover:ring-4 ring-pink-100 transition-all">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Perfil" class="w-full h-full object-cover">
                        @else
                            @php
                                $nombreParaInicial = Auth::user()->persona->nombre ?? Auth::user()->username ?? 'US';
                                $iniciales = strtoupper(substr($nombreParaInicial, 0, 2));
                            @endphp
                            {{ $iniciales }}
                        @endif
                    </div>
                </div>

                <!-- Menú Oculto (Aparece al pasar el mouse por encima) -->
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-pink-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 overflow-hidden transform origin-top-right group-hover:scale-100 scale-95">
                    <!-- Ir al perfil -->
                    <a href="{{ route('admin.perfil.index') }}" class="block px-4 py-3 text-sm font-bold text-gray-700 hover:bg-rosa-claro hover:text-rosa-fuerte transition-colors">
                        <i class="fas fa-user-circle mr-2 text-rosa-fuerte"></i> Editar Perfil
                    </a>
                    <!-- Botón directo de Cerrar Sesión -->
                    <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 border-t border-pink-50 transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                        </button>
                    </form>
                </div>

            </div>
        </div>
        <!-- ============================================================== -->

    </header>

    <!-- Área de Contenido -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-fondo-suave p-4 md:p-8">
        @yield('content')
    </main>

</div>
</body>
</html>
