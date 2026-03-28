@extends('layouts.panel')

@section('title', 'Mis Direcciones - Tulipanes')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Encabezado y botón de agregar -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Mis Direcciones</h2>
            <p class="text-gray-500 mt-1">Gestiona los lugares donde entregaremos tus pasteles.</p>
        </div>
        <button onclick="document.getElementById('modalDireccion').classList.remove('hidden')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Nueva Dirección
        </button>
    </div>

    <!-- Alerta de éxito -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 border border-green-200">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Lista de Direcciones -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($direcciones as $dir)
        <div class="bg-white p-6 rounded-[2rem] border {{ $dir->es_principal ? 'border-rosa-fuerte ring-2 ring-rosa-fuerte/20 shadow-md' : 'border-pink-50 shadow-sm' }} flex items-start gap-4 transition-all">
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-rosa-fuerte flex items-center justify-center shrink-0">
                <i class="fas fa-map-marked-alt text-xl"></i>
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h4 class="font-bold text-gray-800 uppercase text-xs tracking-widest">{{ $dir->nombre_identificador }}</h4>
                    @if($dir->es_principal)
                    <span class="bg-rosa-fuerte text-white text-[9px] px-2 py-1 rounded-full font-black uppercase tracking-wider">Principal</span>
                    @endif
                </div>
                <p class="text-gray-600 font-medium leading-snug">{{ $dir->calle }} #{{ $dir->numero_ext }}, Col. {{ $dir->colonia }}</p>
                <p class="text-gray-400 text-sm mt-1">CP: {{ $dir->codigo_postal }}</p>
                
                <div class="mt-5 pt-4 border-t border-gray-50 flex gap-4">
                    <!-- Formulario para Eliminar Dirección -->
                    <form action="{{ route('cliente.direcciones.destroy', $dir->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta dirección?');">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-500 text-xs font-bold transition-colors flex items-center gap-1">
                            <i class="fas fa-trash-alt"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <!-- Diseño si no hay direcciones -->
        <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border border-dashed border-pink-200">
            <div class="w-20 h-20 bg-fondo-suave rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-home text-3xl text-rosa-fuerte/30"></i>
            </div>
            <h3 class="font-bold text-xl text-gray-600">Aún no tienes direcciones guardadas</h3>
            <p class="text-gray-400 mt-2 mb-6 px-4">Agrega tu primer domicilio para poder realizar pedidos y recibir tus delicias en casa.</p>
            <button onclick="document.getElementById('modalDireccion').classList.remove('hidden')" class="bg-white border-2 border-rosa-fuerte text-rosa-fuerte px-6 py-2 rounded-xl font-bold hover:bg-rosa-claro transition-all">
                Agregar mi primera dirección
            </button>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal para Agregar Dirección -->
<div id="modalDireccion" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-xl rounded-[2.5rem] p-8 md:p-10 shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-serif text-2xl font-bold text-gray-800">Agregar Dirección</h3>
            <button onclick="document.getElementById('modalDireccion').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('cliente.direcciones.store') }}" method="POST" class="grid grid-cols-2 gap-5">
            @csrf
            <div class="col-span-2">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Identificador (Ej: Casa, Oficina)</label>
                <input type="text" name="nombre_identificador" required placeholder="¿Cómo quieres llamar a este lugar?" class="w-full px-5 py-3.5 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none mt-1 text-gray-700 transition-colors">
            </div>
            
            <div class="col-span-2 md:col-span-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Calle</label>
                <input type="text" name="calle" required class="w-full px-5 py-3.5 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none mt-1 text-gray-700 transition-colors">
            </div>
            
            <div class="col-span-2 md:col-span-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Número Ext / Int</label>
                <input type="text" name="numero_ext" required placeholder="Ej. 123-B" class="w-full px-5 py-3.5 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none mt-1 text-gray-700 transition-colors">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Colonia / Fraccionamiento</label>
                <input type="text" name="colonia" required class="w-full px-5 py-3.5 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none mt-1 text-gray-700 transition-colors">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Código Postal</label>
                <input type="text" name="codigo_postal" required maxlength="5" placeholder="00000" class="w-full px-5 py-3.5 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none mt-1 text-gray-700 transition-colors">
            </div>

            <div class="flex justify-end gap-3 col-span-2 mt-4 pt-4 border-t border-pink-50">
                <button type="button" onclick="document.getElementById('modalDireccion').classList.add('hidden')" class="px-6 py-3.5 font-bold text-gray-400 hover:text-gray-600 transition-colors rounded-2xl">
                    Cancelar
                </button>
                <button type="submit" class="bg-rosa-fuerte text-white px-8 py-3.5 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all">
                    Guardar Dirección
                </button>
            </div>
        </form>
    </div>
</div>
@endsection