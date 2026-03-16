@extends('layouts.admin')

@section('title', 'Resumen - Tulipanes')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-gray-800">Resumen de hoy</h2>
        <p class="text-gray-500 mt-1">Aquí tienes un vistazo rápido a cómo va la pastelería.</p>
    </div>

    <!-- Tarjetas de Estadísticas (Cute Style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

        <!-- Tarjeta 1 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-rosa-claro w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-rosa-fuerte text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-pink-200">
                    <i class="fas fa-wallet"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Ventas de Hoy</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">$4,250</p>
                <p class="text-xs text-green-500 font-bold mt-2"><i class="fas fa-arrow-up"></i> 12% más que ayer</p>
            </div>
        </div>

        <!-- Tarjeta 2 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-yellow-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-yellow-400 text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-yellow-200">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Pedidos Pendientes</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">12</p>
                <p class="text-xs text-gray-400 font-bold mt-2">Para entregar hoy</p>
            </div>
        </div>

        <!-- Tarjeta 3 -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-blue-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-blue-400 text-white rounded-2xl flex items-center justify-center text-xl mb-4 shadow-md shadow-blue-200">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider mb-1">Nuevos Clientes</h3>
                <p class="text-3xl font-serif font-bold text-gray-800">8</p>
                <p class="text-xs text-blue-500 font-bold mt-2"><i class="fas fa-arrow-up"></i> Registrados esta semana</p>
            </div>
        </div>

        <!-- Tarjeta 4 -->
        <div class="bg-gradient-to-br from-rosa-fuerte to-rosa-hover rounded-3xl p-6 shadow-lg shadow-pink-200 hover:-translate-y-1 transition-transform duration-300 text-white relative overflow-hidden">
            <i class="fas fa-cake text-8xl absolute -right-4 -bottom-4 opacity-10 transform -rotate-12"></i>
            <div class="relative z-10">
                <h3 class="text-rosa-claro text-sm font-bold uppercase tracking-wider mb-1 mt-4">Producto Estrella</h3>
                <p class="text-2xl font-serif font-bold leading-tight mb-2">Pastel de Zarzamora</p>
                <p class="text-sm text-white/80 border-t border-white/20 pt-2 mt-2">15 vendidos hoy</p>
            </div>
        </div>

    </div>

    <!-- Tabla de Últimos Pedidos (Estilo Suave) -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden">
        <div class="p-6 border-b border-pink-50 flex justify-between items-center bg-white">
            <h3 class="font-serif text-2xl font-bold text-gray-800">Órdenes Recientes</h3>
            <button class="text-rosa-fuerte bg-rosa-claro px-4 py-2 rounded-full text-sm font-bold hover:bg-rosa-fuerte hover:text-white transition-colors">
                Ver todos
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Cliente</th>
                    <th class="px-6 py-4 font-bold">Pedido</th>
                    <th class="px-6 py-4 font-bold">Fecha de Entrega</th>
                    <th class="px-6 py-4 font-bold">Total</th>
                    <th class="px-6 py-4 font-bold rounded-tr-lg">Estado</th>
                </tr>
                </thead>
                <tbody class="text-sm divide-y divide-pink-50">
                <tr class="hover:bg-fondo-suave/50 transition-colors group">
                    <td class="px-6 py-4 font-bold text-gray-700">Eduardo Uriel</td>
                    <td class="px-6 py-4 text-gray-500">#ORD-001</td>
                    <td class="px-6 py-4 text-gray-500">17 Dic 2026</td>
                    <td class="px-6 py-4 font-bold text-rosa-fuerte">$850.00</td>
                    <td class="px-6 py-4">
                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-xs font-bold">Pendiente</span>
                    </td>
                </tr>
                <tr class="hover:bg-fondo-suave/50 transition-colors group">
                    <td class="px-6 py-4 font-bold text-gray-700">María González</td>
                    <td class="px-6 py-4 text-gray-500">#ORD-002</td>
                    <td class="px-6 py-4 text-gray-500">18 Dic 2026</td>
                    <td class="px-6 py-4 font-bold text-rosa-fuerte">$450.00</td>
                    <td class="px-6 py-4">
                        <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-bold">Completado</span>
                    </td>
                </tr>
                <tr class="hover:bg-fondo-suave/50 transition-colors group">
                    <td class="px-6 py-4 font-bold text-gray-700">Sofía Ramos</td>
                    <td class="px-6 py-4 text-gray-500">#ORD-003</td>
                    <td class="px-6 py-4 text-gray-500">20 Dic 2026</td>
                    <td class="px-6 py-4 font-bold text-rosa-fuerte">$1,200.00</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold">En Preparación</span>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
