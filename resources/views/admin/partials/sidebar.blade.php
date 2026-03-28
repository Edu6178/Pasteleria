@php
    // Definimos los estilos una sola vez para no repetir código
    $activo = 'bg-rosa-fuerte text-white shadow-md shadow-pink-200 scale-[1.02]';
    $inactivo = 'text-gray-500 hover:bg-rosa-claro/50 hover:text-rosa-fuerte';
@endphp

    <!-- Sidebar con el parche para ocultar scrollbar y sin bordes duros -->
<div class="h-full flex flex-col bg-white w-64 px-4 py-6 shadow-[10px_0_30px_rgba(0,0,0,0.02)] overflow-y-auto no-scrollbar relative z-20"
     style="-ms-overflow-style: none; scrollbar-width: none;">

    <style>
        /* Ocultar scrollbar en Chrome, Safari y Edge */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>

    <!-- Logo Tulipanes -->
    <div class="flex items-center justify-center mb-8">
        <h1 class="text-2xl font-serif font-bold text-rosa-fuerte tracking-wide">Tulipanes</h1>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex-1 space-y-1">

        <!-- INICIO (Solo se activa si la ruta es EXACTAMENTE dashboard) -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('dashboard') ? $activo : $inactivo }}">
            <i class="fas fa-home w-6 text-center"></i>
            <span>Inicio</span>
        </a>

        <!-- SECCIÓN: CATÁLOGO -->
        <p class="px-4 pt-6 pb-2 text-[10px] font-black text-gray-300 uppercase tracking-widest">Catálogo</p>

        <a href="{{ route('admin.productos.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.productos.*') ? $activo : $inactivo }}">
            <i class="fas fa-birthday-cake w-6 text-center"></i>
            <span>Productos</span>
        </a>

        <a href="{{ route('admin.categorias.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.categorias.*') ? $activo : $inactivo }}">
            <i class="fas fa-list-ul w-6 text-center"></i>
            <span>Categorías</span>
        </a>

        <a href="{{ route('admin.promociones.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.promociones.*') ? $activo : $inactivo }}">
            <i class="fas fa-tags w-6 text-center"></i>
            <span>Promociones</span>
        </a>

        <!-- SECCIÓN: VENTAS -->
        <p class="px-4 pt-6 pb-2 text-[10px] font-black text-gray-300 uppercase tracking-widest">Ventas</p>

        <!-- Botón de Pedidos con contador dinámico -->
<a href="{{ route('admin.pedidos.index') }}"
   class="flex items-center justify-between px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.pedidos.index') ? $activo : $inactivo }}">
    <div class="flex items-center gap-3">
        <i class="fas fa-receipt w-6 text-center"></i>
        <span>Pedidos</span>
    </div>
    <span class="bg-rosa-fuerte text-white text-[10px] px-2 py-0.5 rounded-full font-black">
        {{ \App\Models\Pedido::where('estado', 'Pendiente')->count() }}
    </span>
</a>

<!-- Botón de Reportes (Ahora con su propia ruta funcional) -->
<a href="{{ route('admin.reportes.index') }}"
   class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.reportes.index') ? $activo : $inactivo }}">
    <i class="fas fa-chart-line w-6 text-center"></i>
    <span>Reportes</span>
</a>
        <!-- SECCIÓN: USUARIOS -->
        <p class="px-4 pt-6 pb-2 text-[10px] font-black text-gray-300 uppercase tracking-widest">Usuarios</p>

        <a href="{{ route('admin.clientes.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.clientes.*') ? $activo : $inactivo }}">
            <i class="fas fa-users w-6 text-center"></i>
            <span>Clientes</span>
        </a>

        <a href="{{ route('admin.empleados.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.empleados.index') ? $activo : $inactivo }}">
            <i class="fas fa-user-tie w-6 text-center"></i>
            <span>Empleados</span>
        </a>

        <a href="{{ route('admin.empleados.pendientes') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.empleados.pendientes') ? $activo : $inactivo }}">
            <i class="fas fa-user-check w-6 text-center"></i>
            <span>Solicitudes</span>
        </a>

        <!-- SECCIÓN: SISTEMA (BOTONES RECUPERADOS) -->
        <p class="px-4 pt-6 pb-2 text-[10px] font-black text-gray-300 uppercase tracking-widest">Sistema</p>

     <a href="{{ route('admin.perfil.index') }}" 
   class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.perfil.*') ? $activo : $inactivo }}">
    <i class="fas fa-user-circle w-6 text-center"></i>
    <span>Mi Perfil</span>
</a>

<a href="{{ route('admin.configuracion.index') }}" 
   class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold transition-all duration-300 {{ request()->routeIs('admin.configuracion.*') ? $activo : $inactivo }}">
    <i class="fas fa-cog w-6 text-center"></i>
    <span>Configuración</span>
</a>

    <!-- BOTÓN CERRAR SESIÓN (Ancho y estético) -->
    <div class="mt-8 pt-4 border-t border-pink-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-3 bg-pink-50 hover:bg-pink-100 text-rosa-fuerte px-4 py-4 rounded-2xl font-bold transition-all group">
                <i class="fas fa-sign-out-alt group-hover:-translate-x-1 transition-transform"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</div>
