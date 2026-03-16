<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Tulipanes')</title>

    <!-- Fuentes de tu página original -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Lato:wght@300;400;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Paleta de colores original -->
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

<!-- Sidebar (Partial) -->
@include('admin.partials.sidebar')

<!-- Contenedor Principal -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">

    <!-- Topbar Cute -->
    <header class="h-20 bg-white border-b border-pink-100 flex items-center justify-between px-8 z-10 shrink-0 shadow-sm">

        <div class="flex flex-col">
            <span class="font-script text-2xl text-rosa-fuerte leading-none">¡Hola de nuevo!</span>
            <span class="text-sm text-gray-400 font-bold tracking-wide uppercase">Panel de Control</span>
        </div>

        <!-- Buscador y Perfil Top -->
        <div class="flex items-center gap-6">
            <div class="hidden md:flex items-center bg-fondo-suave rounded-full px-5 py-2.5 border border-pink-100 focus-within:border-rosa-fuerte transition-colors">
                <i class="fas fa-search text-rosa-fuerte/50"></i>
                <input type="text" placeholder="Buscar pedidos..." class="bg-transparent border-none outline-none ml-3 w-64 text-sm text-gray-600 placeholder-gray-400 focus:ring-0">
            </div>

            <div class="flex items-center gap-3 border-l border-pink-100 pl-6">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-700">{{ Auth::user()->persona->nombre }}</p>
                    <p class="text-xs text-rosa-fuerte">Admin</p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->persona->nombre }}&background=E1007E&color=fff&rounded=true" alt="Admin" class="w-10 h-10 shadow-md">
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
