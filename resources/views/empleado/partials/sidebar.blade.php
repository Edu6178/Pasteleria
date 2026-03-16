<aside class="w-72 bg-white border-r border-pink-100 flex flex-col h-full shrink-0 shadow-[4px_0_24px_rgba(253,226,239,0.5)] z-20">
    <div class="h-24 flex items-center justify-center gap-3 border-b border-pink-50">
        <div class="bg-rosa-claro p-2.5 rounded-full text-rosa-fuerte shadow-sm mt-1">
            <i class="fas fa-mitten text-xl"></i>
        </div>
        <h1 class="font-serif text-2xl font-bold text-rosa-fuerte tracking-tight">Área Técnica</h1>
    </div>

    <nav class="flex-1 px-4 py-8 overflow-y-auto space-y-2">
        <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Gestión</p>

        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3.5 bg-rosa-fuerte text-white rounded-2xl shadow-md shadow-pink-200 hover:bg-rosa-hover transition-all group">
            <i class="fas fa-home text-lg"></i>
            <span class="font-bold text-sm tracking-wide">Inicio</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3.5 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-clipboard-list text-lg group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Pedidos a Preparar</span>
            <span class="ml-auto bg-yellow-100 text-yellow-600 text-xs font-bold px-2 py-0.5 rounded-full">5</span>
        </a>

        <a href="#" class="flex items-center gap-4 px-4 py-3.5 text-gray-500 hover:bg-rosa-claro hover:text-rosa-fuerte rounded-2xl transition-all group">
            <i class="fas fa-boxes text-lg group-hover:scale-110 transition-transform"></i>
            <span class="font-bold text-sm tracking-wide">Ver Inventario</span>
        </a>
    </nav>

    <div class="p-6 border-t border-pink-50 bg-gradient-to-t from-fondo-suave to-white">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-3 w-full py-3 px-4 text-rosa-fuerte bg-rosa-claro/50 hover:bg-rosa-claro rounded-2xl font-bold transition-colors">
                <i class="fas fa-sign-out-alt"></i> Salir del turno
            </button>
        </form>
    </div>
</aside>
