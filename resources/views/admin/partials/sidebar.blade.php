<!-- Sidebar Estético y Suave (Admin Completo) -->
<aside class="w-72 bg-white border-r border-pink-100 flex flex-col h-full shrink-0 shadow-[4px_0_24px_rgba(253,226,239,0.5)] z-20 overflow-hidden">

    <!-- Logo -->
    <div class="h-24 flex items-center justify-center gap-3 border-b border-pink-50 shrink-0">
        <div class="bg-rosa-claro p-2.5 rounded-full text-rosa-fuerte shadow-sm mt-1">
            <i class="fas fa-cake-candles text-xl"></i>
        </div>
        <h1 class="font-serif text-3xl font-bold text-rosa-fuerte tracking-tight">Tulipanes</h1>
    </div>

    <!-- Navegación con Scroll -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto space-y-1 scrollbar-hide">

        <!-- DASHBOARD -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3.5 bg-rosa-fuerte text-white rounded-2xl shadow-md shadow-pink-200 hover:bg-rosa-hover transition-all group mb-4">
            <i class="fas fa-home text-lg"></i>
            <span class="font-bold text-sm tracking-wide">Inicio</span>
        </a>

        <!-- SECCIÓN: CATÁLOGO -->
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-6 mb-2">Catálogo</p>

        <a href="{{ route('admin.productos.index') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-birthday-cake text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Productos</span>
        </a>

        <a href="{{ route('admin.categorias.index') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-list text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Categorías</span>
        </a>

        <a href="{{ route('admin.promociones.index') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-tags text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Promociones</span>
        </a>

        <!-- SECCIÓN: VENTAS -->
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-6 mb-2">Ventas</p>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-receipt text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Pedidos</span>
            <span class="ml-auto bg-rosa-fuerte text-white text-[10px] font-bold px-2 py-0.5 rounded-full">3 Nuevos</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-chart-line text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Reportes Financieros</span>
        </a>

        <!-- SECCIÓN: USUARIOS -->
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-6 mb-2">Usuarios</p>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-users text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Clientes</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-id-badge text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Empleados</span>
        </a>

        <a href="{{ route('admin.empleados.pendientes') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-user-check text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Solicitudes</span>
        </a>

        <!-- SECCIÓN: SISTEMA -->
        <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-6 mb-2">Sistema</p>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-user-circle text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Mi Perfil</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-cog text-lg w-6 text-center group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Configuración</span>
        </a>

        <!-- Espacio en blanco al final para que el scroll no corte el último botón -->
        <div class="h-4"></div>
    </nav>

    <!-- Cerrar Sesión -->
    <div class="p-6 border-t border-pink-50 bg-gradient-to-t from-fondo-suave to-white shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 w-full py-3 px-4 text-rosa-fuerte bg-rosa-claro/50 hover:bg-rosa-claro rounded-2xl font-bold transition-colors">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </button>
        </form>
    </div>
</aside>

<!-- Estilo para ocultar la barra de scroll nativa fea, pero seguir permitiendo hacer scroll -->
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
