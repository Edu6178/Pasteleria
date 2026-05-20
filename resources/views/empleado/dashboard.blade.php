@extends('layouts.panel')

@section('title', 'Panel de Empleado - Tulipanes')

@section('content')

    @php
        // Saludo según la hora
        $hora = date('H');
        $saludo = ($hora < 12) ? 'Buenos días' : (($hora < 19) ? 'Buenas tardes' : 'Buenas noches');

        $empleado = auth()->user();
        $nombreEmpleado = $empleado->persona->nombre ?? $empleado->username ?? 'Equipo';
        $puesto = $empleado->tipoTrabajador->nombre_tipo ?? 'Personal Operativo';

        // Consultas a la Base de Datos en tiempo real
        try {
            $nuevosPedidos = \App\Models\Pedido::where('estado', 'Pendiente')->count();
            $enCocina = \App\Models\Pedido::where('estado', 'Preparando')->count();
            $paraEnvio = \App\Models\Pedido::where('estado', 'Listo para envío')->count();

            // Traemos las 4 órdenes más antiguas que necesitan atención
            $urgentes = \App\Models\Pedido::with('cliente.persona')
                ->whereIn('estado', ['Pendiente', 'Preparando'])
                ->orderBy('fecha', 'asc')
                ->take(4)
                ->get();
        } catch (\Exception $e) {
            $nuevosPedidos = 0;
            $enCocina = 0;
            $paraEnvio = 0;
            $urgentes = collect([]);
        }
    @endphp

    <div class="max-w-7xl mx-auto">

        <!-- Encabezado de Bienvenida -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-rosa-fuerte font-bold tracking-widest text-sm uppercase mb-1">{{ $saludo }}</p>
                <h2 class="font-serif text-4xl font-bold text-gray-800">¡Hola, {{ explode(' ', trim($nombreEmpleado))[0] }}!
                </h2>
                <p class="text-gray-500 mt-2 text-lg flex items-center gap-2">
                    <i class="fas fa-id-badge text-rosa-claro"></i> Tienes el rol de <strong
                        class="text-rosa-fuerte">{{ $puesto }}</strong>
                </p>
            </div>
            <div class="hidden md:flex gap-3">
                <span
                    class="bg-white border border-pink-100 text-gray-500 px-5 py-2.5 rounded-full text-sm font-bold shadow-sm flex items-center gap-2">
                    <i class="far fa-clock text-rosa-fuerte"></i> Turno Actual
                </span>
                <span
                    class="bg-white border border-pink-100 text-rosa-fuerte px-5 py-2.5 rounded-full text-sm font-bold shadow-sm">
                    {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM') }}
                </span>
            </div>
        </div>

        <!-- Tarjetas de Trabajo (Métricas Reales) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <!-- Tarjeta 1: Nuevos (Recepción) -->
            <a href="{{ route('empleado.pedidos.recepcion') }}"
                class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 bg-red-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative z-10 flex items-center gap-5">
                    <div
                        class="w-16 h-16 bg-red-100 text-red-500 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-red-200 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-bell animate-bounce"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs font-black uppercase tracking-wider mb-1">Recién Llegados</p>
                        <div class="flex items-end gap-2">
                            <p class="text-4xl font-serif font-bold text-gray-800 leading-none">{{ $nuevosPedidos }}</p>
                            <p class="text-xs text-red-500 font-bold mb-1">Por aceptar</p>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Tarjeta 2: En Cocina -->
            <a href="{{ route('empleado.pedidos.index') }}"
                class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 bg-yellow-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative z-10 flex items-center gap-5">
                    <div
                        class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-yellow-200 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-fire-burner"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs font-black uppercase tracking-wider mb-1">En Cocina</p>
                        <div class="flex items-end gap-2">
                            <p class="text-4xl font-serif font-bold text-gray-800 leading-none">{{ $enCocina }}</p>
                            <p class="text-xs text-yellow-600 font-bold mb-1">Preparando</p>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Tarjeta 3: Para Envío -->
            <a href="{{ route('empleado.envios.index') }}"
                class="bg-white rounded-[2rem] p-6 shadow-sm border border-pink-50 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <div
                    class="absolute -right-6 -top-6 bg-blue-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500">
                </div>
                <div class="relative z-10 flex items-center gap-5">
                    <div
                        class="w-16 h-16 bg-blue-100 text-blue-500 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-blue-200 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs font-black uppercase tracking-wider mb-1">Listos Hoy</p>
                        <div class="flex items-end gap-2">
                            <p class="text-4xl font-serif font-bold text-gray-800 leading-none">{{ $paraEnvio }}</p>
                            <p class="text-xs text-blue-500 font-bold mb-1">Esperando repartidor</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Columna Izquierda: Tabla de Urgencias -->
            <div
                class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-sm border border-pink-50 overflow-hidden flex flex-col">
                <div class="p-8 border-b border-pink-50 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="font-serif text-2xl font-bold text-gray-800">Atención Prioritaria</h3>
                        <p class="text-xs text-gray-400 mt-1 uppercase tracking-widest font-bold">Pedidos más antiguos en
                            cola</p>
                    </div>
                    <a href="{{ route('empleado.pedidos.index') }}"
                        class="text-rosa-fuerte bg-rosa-claro px-5 py-2.5 rounded-full text-sm font-bold hover:bg-rosa-fuerte hover:text-white transition-colors">
                        Ver todos
                    </a>
                </div>

                <div class="p-0 flex-1">
                    @if($urgentes->count() > 0)
                        <table class="w-full text-left">
                            <tbody class="divide-y divide-pink-50">
                                @foreach($urgentes as $pedido)
                                    <tr class="hover:bg-fondo-suave/50 transition-colors">
                                        <td class="px-8 py-5">
                                            <p class="font-black text-gray-700 text-lg">
                                                #{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</p>
                                            <p class="text-xs text-gray-400 font-bold"><i class="far fa-clock"></i>
                                                {{ \Carbon\Carbon::parse($pedido->fecha)->diffForHumans() }}</p>
                                        </td>
                                        <td class="px-8 py-5">
                                            <p class="font-bold text-gray-800">
                                                {{ $pedido->cliente->persona->nombre ?? 'Cliente Web' }}</p>
                                            <p class="text-xs text-gray-500">Destino asignado</p>
                                        </td>
                                        <td class="px-8 py-5 text-right">
                                            @if($pedido->estado == 'Pendiente')
                                                <span
                                                    class="inline-block bg-red-50 text-red-500 px-4 py-1.5 rounded-full text-xs font-bold border border-red-100">
                                                    Recién llegado
                                                </span>
                                            @else
                                                <span
                                                    class="inline-block bg-yellow-50 text-yellow-600 px-4 py-1.5 rounded-full text-xs font-bold border border-yellow-200">
                                                    En Cocina
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="h-full min-h-[200px] flex flex-col items-center justify-center text-center p-8">
                            <div
                                class="w-16 h-16 bg-green-50 text-green-400 rounded-full flex items-center justify-center text-3xl mb-4">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <p class="font-bold text-gray-600 text-lg">¡Mesa limpia!</p>
                            <p class="text-sm text-gray-400">No hay pedidos atrasados o pendientes.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Columna Derecha: Accesos y Utilidades -->
            <div class="space-y-8">
                <!-- Menú Rápido -->
                <div
                    class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-[2.5rem] p-8 shadow-xl text-white relative overflow-hidden">
                    <i
                        class="fas fa-tools absolute -right-6 -bottom-6 text-7xl text-white opacity-5 transform -rotate-12"></i>
                    <h3 class="font-serif text-2xl font-bold mb-6 relative z-10">Herramientas Rápidas</h3>

                    <div class="grid grid-cols-2 gap-4 relative z-10">
                        <a href="{{ route('empleado.inventario') }}"
                            class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                            <i class="fas fa-boxes text-2xl text-rosa-claro group-hover:scale-110 transition-transform"></i>
                            <span class="text-xs font-bold tracking-wide">Inventario</span>
                        </a>

                        <a href="{{ route('empleado.produccion') }}"
                            class="bg-white/10 hover:bg-white/20 border border-white/10 p-4 rounded-2xl flex flex-col items-center justify-center gap-3 transition-all text-center group">
                            <i
                                class="fas fa-file-excel text-2xl text-green-400 group-hover:scale-110 transition-transform"></i>
                            <span class="text-xs font-bold tracking-wide">Reportes</span>
                        </a>
                    </div>
                </div>

                <!-- Información Importante -->
                <div class="bg-rosa-claro/30 rounded-[2.5rem] p-8 border border-pink-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div
                            class="w-8 h-8 bg-rosa-fuerte rounded-full text-white flex items-center justify-center text-sm shadow-md">
                            <i class="fas fa-info"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Avisos del Sistema</h3>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Recuerda revisar constantemente la pestaña de <strong class="text-rosa-fuerte">"Nuevos
                            Pedidos"</strong>. Las órdenes que duren más de 30 minutos sin aceptar se marcarán como
                        retrasadas.
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection