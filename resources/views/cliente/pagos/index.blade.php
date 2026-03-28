@extends('layouts.panel')

@section('title', 'Métodos de Pago - Tulipanes')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Métodos de Pago</h2>
            <p class="text-gray-500 mt-1">Gestiona tus tarjetas para compras más rápidas y seguras.</p>
        </div>
        <button onclick="document.getElementById('modalTarjeta').classList.remove('hidden')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Agregar Tarjeta
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 border border-green-200 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Bucle dinámico para mostrar tarjetas de la BD -->
        @forelse($tarjetas as $tarjeta)
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-[2rem] p-6 text-white shadow-xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full"></div>
            <div class="absolute -right-12 -bottom-12 w-32 h-32 bg-white/5 rounded-full"></div>
            
            <div class="relative z-10">
                <div class="flex justify-between items-center mb-8">
                    <i class="fas fa-microchip text-3xl text-yellow-400/80"></i>
                    <!-- Asignar logo dependiendo si empieza con 4 (Visa) o 5 (Mastercard) - Simulado -->
                    @if(in_array(substr($tarjeta->terminacion, 0, 1), ['4', '5']))
                        <i class="fab fa-cc-visa text-4xl text-white/80"></i>
                    @else
                        <i class="fab fa-cc-mastercard text-4xl text-white/80"></i>
                    @endif
                </div>
                
                <p class="font-mono text-xl tracking-widest mb-2 opacity-90">**** **** **** {{ $tarjeta->terminacion }}</p>
                
                <div class="flex justify-between items-end mt-4">
                    <div>
                        <p class="text-[8px] uppercase tracking-widest opacity-50 mb-1">Titular</p>
                        <p class="font-bold text-sm tracking-wide uppercase">{{ $tarjeta->nombre_tarjeta }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Botón Eliminar Funcional -->
            <form action="{{ route('cliente.metodos_pago.destroy', $tarjeta->id) }}" method="POST" class="absolute top-4 right-4 z-20">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar esta tarjeta?')" class="text-white/50 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-all">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-2 bg-white rounded-[2rem] p-8 border border-dashed border-pink-200 text-center text-gray-400">
                <i class="fas fa-wallet text-4xl mb-3 text-pink-200"></i>
                <p class="font-bold">No tienes tarjetas guardadas.</p>
                <p class="text-sm">Agrega una para facilitar tus próximas compras.</p>
            </div>
        @endforelse

        <!-- Botón para agregar nueva tarjeta -->
        <button onclick="document.getElementById('modalTarjeta').classList.remove('hidden')" class="bg-fondo-suave border-2 border-dashed border-pink-200 rounded-[2rem] p-6 flex flex-col items-center justify-center text-gray-400 hover:text-rosa-fuerte hover:border-rosa-fuerte hover:bg-rosa-claro/20 transition-all min-h-[200px]">
            <i class="fas fa-plus-circle text-4xl mb-3"></i>
            <span class="font-bold">Añadir nueva tarjeta</span>
        </button>
    </div>
</div>

<!-- Modal para Agregar Tarjeta -->
<div id="modalTarjeta" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-serif text-2xl font-bold text-gray-800">Nueva Tarjeta</h3>
            <button type="button" onclick="document.getElementById('modalTarjeta').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form action="{{ route('cliente.metodos_pago.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nombre en la tarjeta</label>
                <!-- Ojo aquí, el name es importante para la BD -->
                <input type="text" name="nombre_tarjeta" required class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700">
            </div>
            
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Número de tarjeta</label>
                <div class="relative">
                    <input type="text" name="numero_tarjeta" placeholder="0000 0000 0000 0000" maxlength="19" required class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono">
                    <i class="far fa-credit-card absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 mt-0.5"></i>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Expiración</label>
                    <input type="text" name="expiracion" placeholder="MM/AA" maxlength="5" required class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono">
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">CVV</label>
                    <input type="password" name="cvv" placeholder="123" maxlength="4" required class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono text-center">
                </div>
            </div>

            <div class="pt-4 flex items-center gap-2 text-xs text-gray-400 font-bold mb-4">
                <i class="fas fa-lock text-green-500"></i> Tus datos están protegidos con encriptación segura.
            </div>

            <button type="submit" class="w-full bg-rosa-fuerte text-white py-4 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all">
                Guardar Tarjeta
            </button>
        </form>
    </div>
</div>
@endsection