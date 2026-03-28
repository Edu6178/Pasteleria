@extends('layouts.panel')

@section('title', 'Logística de Envíos - Tulipanes')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="font-serif text-3xl font-bold text-gray-800">Centro de Envíos</h2>
        <p class="text-gray-500 mt-1">Asigna paquetes a repartidores disponibles y monitorea las entregas.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm border border-green-200">
        <i class="fas fa-truck-fast text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-6xl">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                <th class="px-6 py-4 font-bold">Folio</th>
                <th class="px-6 py-4 font-bold text-center">Estado del Paquete</th>
                <th class="px-6 py-4 font-bold text-center">Repartidor Asignado</th>
                <th class="px-6 py-4 font-bold text-center">Gestión</th>
            </tr>
        </thead>
        <tbody class="text-sm divide-y divide-pink-50">
            @forelse($envios as $envio)
                <tr class="hover:bg-fondo-suave/50 transition-colors">
                    <td class="px-6 py-4 font-black text-gray-700 text-lg">#{{ str_pad($envio->id, 4, '0', STR_PAD_LEFT) }}</td>
                    
                    <td class="px-6 py-4 text-center">
                        @if($envio->estado == 'Listo para envío')
                            <span class="bg-blue-50 text-blue-500 px-3 py-1 rounded-full text-xs font-bold border border-blue-100"><i class="fas fa-box mr-1"></i> Esperando Repartidor</span>
                        @else
                            <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-xs font-bold border border-purple-200"><i class="fas fa-route mr-1"></i> En Camino...</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 text-center">
                        @if($envio->repartidor_id)
                            <div class="flex items-center justify-center gap-2 text-gray-600 font-bold">
                                <div class="w-8 h-8 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center"><i class="fas fa-motorcycle"></i></div>
                                {{ $envio->repartidor->persona->nombre ?? $envio->repartidor->username }}
                            </div>
                        @else
                            <span class="text-gray-400 italic text-xs">Sin asignar</span>
                        @endif
                    </td>

                    <td class="px-6 py-4 flex justify-center gap-2">
                        @if($envio->estado == 'Listo para envío')
                            <form action="{{ route('empleado.envios.asignar', $envio->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                <select name="repartidor_id" required class="px-3 py-2 rounded-xl bg-fondo-suave border border-pink-100 text-xs font-bold text-gray-600 outline-none">
                                    <option value="" disabled selected>Elegir libre...</option>
                                    @foreach($repartidoresLibres as $libre)
                                        <option value="{{ $libre->id }}">{{ $libre->persona->nombre ?? $libre->username }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-rosa-fuerte text-white px-3 py-2 rounded-xl text-xs font-bold hover:bg-rosa-hover shadow-sm"><i class="fas fa-paper-plane"></i></button>
                            </form>
                        @else
                            <form action="{{ route('empleado.envios.completar', $envio->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl font-bold shadow-md transition-colors"><i class="fas fa-flag-checkered mr-2"></i> Confirmar Entrega</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400 font-bold"><i class="fas fa-check-circle text-4xl mb-3 text-green-200"></i><br>Bandeja de envíos limpia.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection