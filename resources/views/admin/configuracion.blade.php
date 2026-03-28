@extends('layouts.panel')

@section('title', 'Configuración - Tulipanes')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Configuración del Sistema</h2>
        <p class="text-gray-500 mt-1">Ajustes generales de la pastelería y parámetros del negocio.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.configuracion.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-pink-50">
            <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-store text-rosa-fuerte"></i> Información del Negocio
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nombre de la Pastelería</label>
                    <input type="text" value="Pastelería Tulipanes" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Correo de Ventas</label>
                    <input type="email" value="ventas@tulipanes.com" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Teléfono de Contacto</label>
                    <input type="text" value="555-123-4567" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Dirección Física</label>
                    <textarea rows="2" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all resize-none">Calle de las Flores #123, Ciudad de México.</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-pink-50">
            <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-percentage text-rosa-fuerte"></i> Parámetros de Venta
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Impuesto (IVA %)</label>
                    <input type="number" value="16" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Moneda</label>
                    <select class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                        <option value="MXN">Peso Mexicano (MXN)</option>
                        <option value="USD">Dólar (USD)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-rosa-fuerte text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-2">
                <i class="fas fa-save"></i> Guardar Configuración
            </button>
        </div>
    </form>
</div>
@endsection