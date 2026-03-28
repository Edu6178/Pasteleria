@extends('layouts.panel')

@section('title', 'Ofertas y Promociones - Tulipanes')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-12">
        <div class="flex items-center gap-2 text-xs font-bold text-rosa-fuerte/50 uppercase tracking-widest mb-4">
            <i class="fas fa-gift"></i>
            <span>Ofertas exclusivas para ti</span>
        </div>
        <h2 class="font-serif text-4xl font-bold text-gray-800 leading-tight">Pasteles en Promoción</h2>
        <p class="text-gray-500 mt-2">Aprovecha estos precios especiales por tiempo limitado.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($productos as $prod)
            @php $promo = $prod->promociones->first(); @endphp
            <div class="group bg-white rounded-[3rem] overflow-hidden border border-pink-50 shadow-sm hover:shadow-2xl transition-all duration-500">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute top-6 left-6 z-10 bg-rosa-fuerte text-white text-[11px] font-black px-4 py-2 rounded-full shadow-lg animate-pulse">
                        {{ $promo->nombre_promo ?? 'OFERTA' }}
                    </div>
                    <img src="{{ $prod->foto ? asset('storage/'.$prod->foto) : 'https://via.placeholder.com/600x600' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-8">
                    <h3 class="font-bold text-gray-800 text-xl mb-4">{{ $prod->nombre_p }}</h3>
                    <div class="flex items-end gap-3 mb-6">
                        <p class="text-3xl font-black text-rosa-fuerte">${{ number_format($prod->precio, 2) }}</p>
                        <p class="text-gray-300 line-through text-lg font-bold mb-1">${{ number_format($prod->precio * 1.25, 2) }}</p>
                    </div>
                    <a href="{{ route('cliente.catalogo.show', $prod->id) }}" class="block w-full text-center bg-fondo-suave text-rosa-fuerte font-bold py-4 rounded-2xl hover:bg-rosa-claro transition-all">
                        Ver detalles
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border border-pink-50">
                <p class="text-gray-400 font-bold">Por el momento no hay promociones activas. ¡Vuelve pronto!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection