@extends('layouts.app')

@section('title', 'Iniciar Sesión - Tulipanes')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] bg-fondo-suave px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border-t-4 border-rosa-fuerte">
        
        <div class="text-center mb-8">
            <i class="fas fa-user-circle text-5xl text-rosa-fuerte mb-3"></i>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Bienvenido de nuevo</h2>
            <p class="text-gray-500 text-sm mt-2">Ingresa a tu cuenta para continuar tus compras</p>
        </div>

        <!-- NUEVA CAJA VERDE PARA ÉXITOS -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl mb-6 text-sm flex items-center gap-3 shadow-sm">
                <i class="fas fa-check-circle text-xl text-green-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- CAJA ROJA ORIGINAL PARA ERRORES REALES -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
                <strong>¡Error!</strong> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                <input type="email" name="correo" required value="{{ old('correo') }}" placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-lg bg-gray-50 border @error('correo') border-red-500 @else border-gray-200 @enderror focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Contraseña</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-rosa-fuerte focus:ring-rosa-fuerte w-4 h-4">
                    <span class="text-sm text-gray-600">Recordarme</span>
                </label>
                <!-- ENLACE CORREGIDO AQUÍ -->
                <a href="{{ route('password.request') }}" class="text-sm text-rosa-fuerte hover:underline font-semibold">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-lg px-4 py-3 hover:bg-rosa-hover transition duration-300 shadow-md">
                Iniciar Sesión
            </button>
        </form>

        <p class="text-center text-gray-600 mt-8 text-sm">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-rosa-fuerte font-bold hover:underline">Regístrate aquí</a>
        </p>
    </div>
</div>
@endsection