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

<!-- Magia Arquitectónica: Carga el sidebar dependiendo del rol -->
@php
    $rol = trim(strtolower(Auth::user()->rol->nombre_rol));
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

    <!-- Topbar Cute -->
    <header class="h-20 bg-white border-b border-pink-100 flex items-center justify-between px-8 z-10 shrink-0 shadow-sm">
        <div class="flex flex-col">
            <span class="font-script text-2xl text-rosa-fuerte leading-none">¡Hola, {{ explode(' ', Auth::user()->persona->nombre)[0] }}!</span>
            <span class="text-sm text-gray-400 font-bold tracking-wide uppercase">Bienvenido(a) a tu espacio</span>
        </div>

        <div class="flex items-center gap-6">
            <!-- Botón Volver a la Tienda (Visible para todos) -->
            <a href="{{ route('home') }}" class="hidden md:flex items-center gap-2 text-rosa-fuerte font-bold hover:bg-rosa-claro px-4 py-2 rounded-full transition-colors">
                <i class="fas fa-store"></i> Ir a la tienda
            </a>

            <div class="flex items-center gap-3 border-l border-pink-100 pl-6">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-700">{{ Auth::user()->persona->nombre }}</p>
                    <p class="text-xs text-rosa-fuerte capitalize">{{ $rol }}</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->persona->nombre }}&background=E1007E&color=fff&rounded=true" alt="Perfil" class="w-10 h-10 shadow-md">
            </div>
        </div>
    </header>

    <!-- Área de Contenido -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-fondo-suave p-8">
        @yield('content')
    </main>

</div>
</body>
</html>
