@extends('layouts.app')

@section('title', 'Crear Nueva Contraseña - Tulipanes')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] bg-fondo-suave px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border-t-4 border-rosa-fuerte">

        <div class="text-center mb-8">
            <div class="bg-green-50 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-gray-800">Elige tu nueva contraseña</h2>
            <p class="text-gray-500 text-sm mt-2">Casi listo, solo ingresa tu nueva clave de acceso.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 text-sm shadow-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf
            <!-- Ocultamos el token de seguridad -->
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tu Correo</label>
                <input type="email" name="correo" value="{{ $correo }}" readonly class="w-full px-4 py-3 rounded-lg bg-gray-100 border border-gray-200 text-gray-500 font-bold focus:outline-none cursor-not-allowed">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nueva Contraseña</label>
                <input type="password" name="password" required placeholder="Mínimo 8 caracteres" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required placeholder="Repite la contraseña" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-lg px-4 py-3 mt-4 hover:bg-rosa-hover transition duration-300 shadow-md">
                Actualizar Contraseña
            </button>
        </form>
    </div>
</div>
@endsection