@php
    // Definimos los estilos para asegurar que NO se traslapen
    $activo = 'bg-rosa-fuerte text-white shadow-md shadow-pink-200 scale-[1.02]';
    $inactivo = 'text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte transition-all duration-300';
@endphp

<aside class="w-72 bg-white border-r border-pink-100 flex flex-col h-full shrink-0 shadow-[4px_0_24px_rgba(253,226,239,0.5)] z-20 overflow-y-auto no-scrollbar" style="scrollbar-width: none;">
    
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>

    <!-- Encabezado: Área Técnica -->
    <div class="h-24 flex items-center justify-center gap-3 border-b border-pink-50 shrink-0">
        <div class="bg-rosa-claro p-2.5 rounded-full text-rosa-fuerte shadow-sm">
            <i class="fas fa-mitten text-xl"></i>
        </div>
        <div>
            <h1 class="font-serif text-xl font-bold text-rosa-fuerte leading-none">Área Técnica</h1>
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">
                {{ auth()->user()->tipoTrabajador->nombre_tipo ?? 'Personal' }}
            </p>
        </div>
    </div>

    <!-- Navegación Principal -->
    <nav class="flex-1 px-4 py-8 space-y-2">
        <p class="px-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Operaciones</p>

        <!-- INICIO -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('dashboard') ? $activo : $inactivo }}">
            <i class="fas fa-home text-lg w-6 text-center"></i>
            <span>Inicio</span>
        </a>

        <!-- 1. RECEPCIÓN (Nuevos Pedidos) -->
        <a href="{{ route('empleado.pedidos.recepcion') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('empleado.pedidos.recepcion') ? $activo : $inactivo }}">
            <i class="fas fa-bell text-lg w-6 text-center"></i>
            <span>Nuevos Pedidos</span>
        </a>

        <!-- 2. COCINA (Preparación) -->
        <a href="{{ route('empleado.pedidos.index') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('empleado.pedidos.index') ? $activo : $inactivo }}">
            <i class="fas fa-blender text-lg w-6 text-center"></i>
            <span>Cocina / Preparación</span>
        </a>

        <!-- 3. ENVÍOS (Logística) -->
        <a href="{{ route('empleado.envios.index') }}" 
           class="flex items-center justify-between px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('empleado.envios.*') ? $activo : $inactivo }}">
            <div class="flex items-center gap-4">
                <i class="fas fa-truck-fast text-lg w-6 text-center"></i>
                <span>Envíos / Logística</span>
            </div>
        </a>

        <!-- 4. EXCEL (Producción) -->
        <a href="{{ route('empleado.produccion') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('empleado.produccion') ? $activo : $inactivo }}">
            <i class="fas fa-file-excel text-lg w-6 text-center"></i>
            <span>Historial Mensual</span>
        </a>

        <!-- 5. INVENTARIO -->
        <a href="{{ route('empleado.inventario') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('empleado.inventario') ? $activo : $inactivo }}">
            <i class="fas fa-boxes text-lg w-6 text-center"></i>
            <span>Inventario</span>
        </a>

        <p class="px-5 pt-8 pb-3 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Configuración</p>

        <a href="{{ route('admin.perfil.index') }}" 
           class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('admin.perfil.*') ? $activo : $inactivo }}">
            <i class="fas fa-user-circle text-lg w-6 text-center"></i>
            <span>Mi Perfil</span>
        </a>
    </nav>

    <!-- PIE DE SIDEBAR -->
    <div class="p-6 border-t border-pink-50">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 w-full py-4 px-4 text-rosa-fuerte bg-rosa-claro/50 hover:bg-rosa-claro rounded-[20px] font-bold transition-all group">
                <i class="fas fa-sign-out-alt group-hover:translate-x-1 transition-transform"></i> 
                <span>Finalizar Turno</span>
            </button>
        </form>
    </div>
</aside>