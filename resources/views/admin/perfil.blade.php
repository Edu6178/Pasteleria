@extends('layouts.panel')

@section('title', 'Mi Perfil - Tulipanes')

@section('content')
<div class="max-w-4xl">
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Mi Perfil</h2>
        <p class="text-gray-500 mt-1">Gestiona tu información personal y credenciales de acceso.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.perfil.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-pink-50">
            <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-user-edit text-rosa-fuerte"></i> Datos Personales
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ $cuenta->persona->nombre }}" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Apellido Paterno</label>
                    <input type="text" name="apellido_p" value="{{ $cuenta->persona->apellido_p }}" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Teléfono</label>
                    <input type="text" name="telefono" value="{{ $cuenta->persona->telefono }}" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                    <input type="email" name="correo" value="{{ $cuenta->correo }}" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm border border-pink-50">
            <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                <i class="fas fa-key text-rosa-fuerte"></i> Seguridad
            </h3>
            <p class="text-xs text-gray-400 mb-6 italic">Deja los campos en blanco si no deseas cambiar tu contraseña.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nueva Contraseña</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white outline-none transition-all">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-rosa-fuerte text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-2">
                <i class="fas fa-save"></i> Guardar Cambios
            </button>
        </div>
    </form>
</div>
@endsection