@extends('layouts.app')

@section('title', 'Iniciar Sesión - Rosa de Sarón')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] bg-fondo-suave px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border-t-4 border-rosa-fuerte">
        
        <div class="text-center mb-8">
            <i class="fas fa-user-circle text-5xl text-rosa-fuerte mb-3"></i>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Bienvenido de nuevo</h2>
            <p class="text-gray-500 text-sm mt-2">Ingresa a tu cuenta para continuar tus compras</p>
        </div>

        <!-- Formulario Visual (Aún no conectado a BD) -->
        <form action="#" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                <input type="email" placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Contraseña</label>
                <input type="password" placeholder="••••••••" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="rounded text-rosa-fuerte focus:ring-rosa-fuerte w-4 h-4">
                    <span class="text-sm text-gray-600">Recordarme</span>
                </label>
                <a href="#" class="text-sm text-rosa-fuerte hover:underline font-semibold">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="button" class="w-full bg-rosa-fuerte text-white font-bold rounded-lg px-4 py-3 hover:bg-rosa-hover transition duration-300 shadow-md">
                Iniciar Sesión
            </button>
        </form>

        <p class="text-center text-gray-600 mt-8 text-sm">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-rosa-fuerte font-bold hover:underline">Regístrate aquí</a>
        </p>
    </div>
</div>
@endsection