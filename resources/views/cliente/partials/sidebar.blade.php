@php
    $activo = 'bg-rosa-fuerte text-white shadow-md shadow-pink-200 scale-[1.02]';
    $inactivo = 'text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte transition-all duration-300';
@endphp

<aside class="w-72 bg-white border-r border-pink-100 flex flex-col h-full shrink-0 shadow-[4px_0_24px_rgba(253,226,239,0.05)] z-20 overflow-y-auto no-scrollbar" style="scrollbar-width: none;">
    <style>.no-scrollbar::-webkit-scrollbar { display: none; }</style>

    <div class="h-24 flex items-center justify-center gap-3 border-b border-pink-50 shrink-0">
        <div class="bg-rosa-claro p-2.5 rounded-full text-rosa-fuerte shadow-sm">
            <i class="fas fa-shopping-bag text-xl"></i>
        </div>
        <h1 class="font-serif text-2xl font-bold text-rosa-fuerte tracking-tight">Tulipanes</h1>
    </div>

    
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('dashboard') ? $activo : $inactivo }}">
            <i class="fas fa-home text-lg w-6 text-center"></i>
            <span>Mi Panel</span>
        </a>

    <nav class="flex-1 px-4 py-8 space-y-2">
        <p class="px-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Explorar</p>

        <a href="{{ route('cliente.catalogo.index') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('cliente.catalogo.*') ? $activo : $inactivo }}">
            <i class="fas fa-store text-lg w-6 text-center"></i>
            <span>Ver Catálogo</span>
        </a>

        <a href="{{ route('cliente.favoritos') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('cliente.favoritos') ? $activo : $inactivo }}">
    <i class="fas fa-heart text-lg w-6 text-center"></i>
    <span>Mis Favoritos</span>
</a>

        <!-- BOTÓN DE PROMOCIONES (NUEVO) -->
        <a href="{{ route('cliente.promociones') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('cliente.promociones') ? $activo : $inactivo }}">
            <i class="fas fa-percentage text-lg w-6 text-center"></i>
            <span>Promociones</span>
        </a>

        <a href="{{ route('cliente.carrito') }}" class="flex items-center justify-between px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('cliente.carrito') ? $activo : $inactivo }}">
            <div class="flex items-center gap-4">
                <i class="fas fa-shopping-cart text-lg w-6 text-center"></i>
                <span>Mi Carrito</span>
            </div>
            <!-- El contador se puede cargar dinámicamente -->
            <span class="bg-rosa-fuerte text-white text-[10px] px-2 py-0.5 rounded-full font-black">
                {{ \App\Models\Carrito::where('cuenta_id', auth()->id())->sum('cantidad') }}
            </span>
        </a>


        <p class="px-4 pt-8 pb-3 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Mi Actividad</p>

        <a href="{{ route('cliente.compras') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] transition-all duration-300 {{ request()->routeIs('cliente.compras') ? $activo : $inactivo }}">
                    <i class="fas fa-history text-lg w-6 text-center"></i>
                    <span>Mis Compras</span>
                </a>

                <a href="{{ route('cliente.direcciones') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] transition-all duration-300 {{ request()->routeIs('cliente.direcciones') ? $activo : $inactivo }}">
                    <i class="fas fa-map-marker-alt text-lg w-6 text-center"></i>
                    <span>Mis Direcciones</span>
                </a>

        <p class="px-5 pt-8 pb-3 text-[10px] font-black text-gray-300 uppercase tracking-[0.2em]">Configuración</p>

        <a href="{{ route('admin.perfil.index') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] {{ request()->routeIs('admin.perfil.*') ? $activo : $inactivo }}">
            <i class="fas fa-user-circle text-lg w-6 text-center"></i>
            <span>Mi Perfil</span>
        </a>

        <a href="{{ route('cliente.metodos_pago') }}" class="flex items-center gap-4 px-5 py-4 rounded-2xl font-bold text-[15px] transition-all duration-300 {{ request()->routeIs('cliente.metodos_pago') ? $activo : $inactivo }}">
                    <i class="fas fa-credit-card text-lg w-6 text-center"></i>
                    <span>Métodos de Pago</span>
                </a>
    </nav>

    <div class="p-6 border-t border-pink-50">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 w-full py-4 px-4 text-rosa-fuerte bg-pink-50/50 hover:bg-rosa-claro rounded-[20px] font-bold transition-all group">
                <i class="fas fa-sign-out-alt"></i> <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>


