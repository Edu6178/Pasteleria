@php
    $activo = 'bg-rosa-fuerte text-white shadow-md shadow-pink-200';
    $inactivo = 'text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte';
@endphp

    <!-- He añadido "no-scrollbar" y un estilo inline para asegurar que desaparezca -->
<div class="h-full flex flex-col bg-white border-r border-pink-50 w-64 px-4 py-6 shadow-sm overflow-y-auto no-scrollbar"
     style="-ms-overflow-style: none; scrollbar-width: none;">

    <style>
        /* Estilo para navegadores basados en Webkit (Chrome, Safari, Edge) */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>

    <!-- Logo -->
    <div class="flex items-center justify-center mb-8">
        <h1 class="text-2xl font-serif font-bold text-rosa-fuerte tracking-wide">Tulipanes</h1>
    </div>

    <!-- Navegación -->
    <nav class="flex-1 space-y-1">
        <!-- INICIO -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('dashboard') ? $activo : $inactivo }}">
            <i class="fas fa-home w-6 text-center"></i>
            <span>Inicio</span>
        </a>

        <!-- SECCIÓN: CATÁLOGO -->
        <p class="px-4 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Catálogo</p>

        <a href="{{ route('admin.productos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.productos.*') ? $activo : $inactivo }}">
            <i class="fas fa-birthday-cake w-6 text-center"></i>
            <span>Productos</span>
        </a>

        <a href="{{ route('admin.categorias.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.categorias.*') ? $activo : $inactivo }}">
            <i class="fas fa-list w-6 text-center"></i>
            <span>Categorías</span>
        </a>

        <a href="{{ route('admin.promociones.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.promociones.*') ? $activo : $inactivo }}">
            <i class="fas fa-tags w-6 text-center"></i>
            <span>Promociones</span>
        </a>

        <!-- SECCIÓN: VENTAS -->
        <p class="px-4 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Ventas</p>

        <a href="#" class="flex items-center justify-between px-4 py-3 rounded-2xl font-bold transition-all text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte">
            <div class="flex items-center gap-3">
                <i class="fas fa-receipt w-6 text-center"></i>
                <span>Pedidos</span>
            </div>
            <span class="bg-rosa-fuerte text-white text-[10px] px-2 py-0.5 rounded-full">3 Nuevos</span>
        </a>

        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte">
            <i class="fas fa-chart-line w-6 text-center"></i>
            <span>Reportes Financieros</span>
        </a>

        <!-- SECCIÓN: USUARIOS -->
        <p class="px-4 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-widest">Usuarios</p>

        <a href="{{ route('admin.clientes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.clientes.*') ? $activo : $inactivo }}">
            <i class="fas fa-users w-6 text-center"></i>
            <span>Clientes</span>
        </a>

        <a href="{{ route('admin.empleados.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.empleados.index') ? $activo : $inactivo }}">
            <i class="fas fa-user-tie w-6 text-center"></i>
            <span>Empleados Activos</span>
        </a>

        <a href="{{ route('admin.empleados.pendientes') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all {{ request()->routeIs('admin.empleados.pendientes') ? $activo : $inactivo }}">
            <i class="fas fa-user-check w-6 text-center"></i>
            <span>Solicitudes</span>
        </a>
    </nav>

    <!-- BOTÓN CERRAR SESIÓN -->
    <div class="mt-8 pt-4 border-t border-pink-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-3 bg-pink-50 hover:bg-pink-100 text-rosa-fuerte px-4 py-3 rounded-2xl font-bold transition-all">
                <i class="fas fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</div>
