@extends('layouts.panel')

@section('title', 'Mi Cuenta - Tulipanes')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Mi Resumen</h2>
        <p class="text-gray-500 mt-1">Qué gusto verte por aquí. ¿Un antojito para hoy?</p>
    </div>

    <!-- Banner Promocional Adentro del Panel -->
    <div class="bg-gradient-to-r from-rosa-claro to-white rounded-3xl p-8 shadow-sm border border-pink-100 mb-10 flex flex-col md:flex-row items-center justify-between">
        <div>
            <h3 class="font-serif text-2xl font-bold text-rosa-fuerte mb-2">¡Tienes envío gratis!</h3>
            <p class="text-gray-600">Por ser cliente nuevo, tu primer pedido a domicilio corre por nuestra cuenta.</p>
            <a href="{{ route('pasteles') }}" class="inline-block mt-4 bg-rosa-fuerte text-white px-6 py-2 rounded-full font-bold shadow-md hover:bg-rosa-hover transition-colors">
                Pedir ahora
            </a>
        </div>
        <i class="fas fa-gift text-6xl text-rosa-fuerte/20 mt-4 md:mt-0"></i>
    </div>

    <h3 class="font-bold text-gray-700 uppercase tracking-widest text-sm mb-4">Estado de tu último pedido</h3>

    <!-- Estado de Pedido Vacío (Porque es nuevo) -->
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-pink-50 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-3xl text-gray-300"></i>
        </div>
        <p class="text-gray-500 font-bold">Aún no tienes pedidos activos.</p>
        <p class="text-sm text-gray-400 mt-1">¡Ve al catálogo y elige tu pastel favorito!</p>
    </div>
@endsection
