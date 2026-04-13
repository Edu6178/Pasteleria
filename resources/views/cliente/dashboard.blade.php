@extends('layouts.panel')

@section('title', 'Mi Espacio - Tulipanes')

@section('content')

@php
    // Obtenemos la hora para un saludo dinámico
    $hora = date('H');
    $saludo = ($hora < 12) ? 'Buenos días' : (($hora < 19) ? 'Buenas tardes' : 'Buenas noches');
    
    // Intentamos sacar el nombre del usuario, si no, un apodo cariñoso
    $nombreCliente = auth()->user()->username ?? 'amante del postre';

    // Consultas rápidas para las estadísticas (protegidas por try/catch por si faltan tablas)
    try {
        $totalFavoritos = \App\Models\Favorito::where('cuenta_id', auth()->id())->count();
        $itemsCarrito = \App\Models\Carrito::where('cuenta_id', auth()->id())->sum('cantidad');
        $pedidosActivos = \App\Models\Pedido::where('cuenta_id', auth()->id())
                                           ->whereNotIn('estado', ['Entregado', 'Cancelado'])
                                           ->count();
        $ultimosPedidos = \App\Models\Pedido::where('cuenta_id', auth()->id())
                                           ->orderBy('fecha', 'desc')
                                           ->take(3)
                                           ->get();
    } catch (\Exception $e) {
        $totalFavoritos = 0; $itemsCarrito = 0; $pedidosActivos = 0; $ultimosPedidos = collect([]);
    }
@endphp

<div class="max-w-6xl mx-auto">
    
    <!-- Encabezado de Bienvenida -->
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-rosa-fuerte font-bold tracking-widest text-sm uppercase mb-1">{{ $saludo }}</p>
            <h2 class="font-serif text-4xl font-bold text-gray-800">¡Hola, {{ ucfirst($nombreCliente) }}!</h2>
            <p class="text-gray-500 mt-2 text-lg">Bienvenido(a) a tu espacio dulce. ¿Qué se nos antoja hoy?</p>
        </div>
        <div class="hidden md:block">
            <span class="bg-white border border-pink-100 text-rosa-fuerte px-4 py-2 rounded-full text-sm font-bold shadow-sm">
                <i class="fas fa-calendar-alt mr-2"></i> {{ now()->locale('es')->isoFormat('d [de] MMMM') }}
            </span>
        </div>
    </div>

    <!-- Banner Promocional -->
    <div class="bg-gradient-to-r from-rosa-fuerte to-pink-500 rounded-[2.5rem] p-8 md:p-10 shadow-lg shadow-pink-200 mb-12 flex flex-col md:flex-row items-center justify-between relative overflow-hidden group">
        <!-- Decoración de fondo -->
        <i class="fas fa-certificate absolute -right-10 -bottom-10 text-9xl text-white opacity-10 group-hover:rotate-12 transition-transform duration-1000"></i>
        <i class="fas fa-star absolute top-5 right-1/4 text-3xl text-white opacity-20 animate-pulse"></i>

        <div class="relative z-10 text-white text-center md:text-left mb-6 md:mb-0">
            <span class="inline-block bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-3 border border-white/30">
                Regalo de Bienvenida
            </span>
            <h3 class="font-serif text-3xl md:text-4xl font-bold mb-2">¡Tienes envío gratis!</h3>
            <p class="text-pink-50 max-w-md">Por ser parte de la familia Tulipanes, tu primer pedido a domicilio corre por nuestra cuenta.</p>
            
            <a href="{{ route('cliente.catalogo.index') }}" class="inline-block mt-6 bg-white text-rosa-fuerte px-8 py-3 rounded-full font-bold shadow-md hover:bg-gray-50 hover:scale-105 transition-all">
                Hacer mi primer pedido
            </a>
        </div>
        <div class="relative z-10 w-32 h-32 md:w-40 md:h-40 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center border-4 border-white/20 shadow-inner">
            <i class="fas fa-gift text-6xl md:text-7xl text-white"></i>
        </div>
    </div>

    <!-- Grid de Estadísticas y Accesos -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        
        <!-- Tarjetas de Resumen (Ocupan 2 columnas en Desktop) -->
        <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Tarjeta: Pedidos Activos -->
            <div class="bg-white rounded-3xl p-6 border border-pink-50 shadow-sm hover:shadow-md transition-shadow flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-truck-fast"></i>
                </div>
                <h4 class="text-3xl font-black text-gray-800">{{ $pedidosActivos }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Pedidos Activos</p>
            </div>

            <!-- Tarjeta: En Carrito -->
            <a href="{{ route('cliente.carrito') }}" class="bg-white rounded-3xl p-6 border border-pink-50 shadow-sm hover:shadow-md hover:border-rosa-claro transition-all flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 bg-pink-50 text-rosa-fuerte rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h4 class="text-3xl font-black text-gray-800">{{ $itemsCarrito }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">En Carrito</p>
            </a>

            <!-- Tarjeta: Favoritos -->
            <a href="{{ route('cliente.favoritos') }}" class="bg-white rounded-3xl p-6 border border-pink-50 shadow-sm hover:shadow-md hover:border-rosa-claro transition-all flex flex-col items-center justify-center text-center group">
                <div class="w-14 h-14 bg-red-50 text-red-500 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-heart"></i>
                </div>
                <h4 class="text-3xl font-black text-gray-800">{{ $totalFavoritos }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Favoritos</p>
            </a>
        </div>

        <!-- Accesos Rápidos (Ocupa 1 columna) -->
        <div class="bg-white rounded-3xl p-6 border border-pink-50 shadow-sm">
            <h3 class="font-bold text-gray-800 uppercase tracking-widest text-xs mb-6 border-b border-gray-100 pb-2">Atajos Rápidos</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('cliente.catalogo.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-2xl hover:bg-rosa-claro/50 text-gray-500 hover:text-rosa-fuerte transition-colors">
                    <i class="fas fa-store text-2xl"></i>
                    <span class="text-xs font-bold">Catálogo</span>
                </a>
                <a href="{{ route('cliente.promociones') }}" class="flex flex-col items-center gap-2 p-4 rounded-2xl hover:bg-rosa-claro/50 text-gray-500 hover:text-rosa-fuerte transition-colors">
                    <i class="fas fa-percentage text-2xl"></i>
                    <span class="text-xs font-bold">Ofertas</span>
                </a>
                <a href="#" class="flex flex-col items-center gap-2 p-4 rounded-2xl hover:bg-rosa-claro/50 text-gray-500 hover:text-rosa-fuerte transition-colors">
                    <i class="fas fa-map-marker-alt text-2xl"></i>
                    <span class="text-xs font-bold">Direcciones</span>
                </a>
                <a href="{{ route('admin.perfil.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-2xl hover:bg-rosa-claro/50 text-gray-500 hover:text-rosa-fuerte transition-colors">
                    <i class="fas fa-user-cog text-2xl"></i>
                    <span class="text-xs font-bold">Ajustes</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Actividad Reciente -->
    <div>
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-gray-800 uppercase tracking-widest text-sm">Estado de tus pedidos</h3>
            <a href="#" class="text-xs font-bold text-rosa-fuerte hover:underline">Ver historial completo</a>
        </div>

        @if($ultimosPedidos->count() > 0)
            <!-- Si hay pedidos -->
            <div class="bg-white rounded-3xl border border-pink-50 shadow-sm overflow-hidden">
                @foreach($ultimosPedidos as $pedido)
                    <div class="p-6 border-b border-gray-50 last:border-0 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-gray-50/50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center {{ $pedido->estado == 'Pendiente' ? 'bg-orange-100 text-orange-500' : 'bg-green-100 text-green-500' }}">
                                <i class="fas {{ $pedido->estado == 'Pendiente' ? 'fa-clock' : 'fa-check' }}"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">Pedido #{{ str_pad($pedido->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($pedido->fecha)->format('d M Y') }} • ${{ number_format($pedido->total_pago, 2) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $pedido->estado == 'Pendiente' ? 'bg-orange-50 text-orange-600 border border-orange-200' : 'bg-green-50 text-green-600 border border-green-200' }}">
                                {{ $pedido->estado }}
                            </span>
                            <a href="#" class="text-gray-400 hover:text-rosa-fuerte transition-colors">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Estado de Pedido Vacío -->
            <div class="bg-white rounded-[2rem] p-10 shadow-sm border border-pink-50 text-center flex flex-col items-center">
                <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mb-5 border-4 border-white shadow-inner">
                    <i class="fas fa-box-open text-4xl text-rosa-fuerte/40"></i>
                </div>
                <h4 class="font-serif text-2xl font-bold text-gray-800 mb-2">Aún no tienes pedidos</h4>
                <p class="text-gray-500 max-w-sm mb-6">Tu historial está vacío. ¡Ve al catálogo y pide tu primer postre para endulzar tu día!</p>
                <a href="{{ route('cliente.catalogo.index') }}" class="bg-rosa-fuerte text-white px-6 py-3 rounded-full font-bold shadow-md hover:bg-rosa-hover transition-colors">
                    Explorar Productos
                </a>
            </div>
        @endif
    </div>

</div>
@endsection