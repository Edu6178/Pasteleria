@extends('layouts.app')

@section('title', 'Recuperar Contraseña - Tulipanes')

@section('content')
<div class="flex items-center justify-center min-h-[70vh] bg-fondo-suave px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 border-t-4 border-rosa-fuerte">

        <div class="text-center mb-8">
            <div class="bg-rosa-claro w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-rosa-fuerte">
                <i class="fas fa-unlock-alt text-2xl"></i>
            </div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Recuperar Acceso</h2>
            <p class="text-gray-500 text-sm mt-2">Ingresa tu correo electrónico y te enviaremos las instrucciones para restablecer tu contraseña.</p>
        </div>

        <!-- Alerta de Éxito Simulado -->
        @if(session('status'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-4 rounded-xl mb-6 text-sm flex items-start gap-3 shadow-sm">
                <i class="fas fa-envelope-open-text text-xl shrink-0 mt-0.5"></i>
                <span><strong class="block mb-1">¡Correo enviado!</strong> {{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                <input type="email" name="correo" required placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
            </div>

            <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-lg px-4 py-3 hover:bg-rosa-hover transition duration-300 shadow-md flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane"></i> Enviar Enlace
            </button>
        </form>

        <div class="text-center mt-8 border-t border-pink-50 pt-6">
            <a href="{{ route('login') }}" class="text-gray-500 font-bold hover:text-rosa-fuerte transition-colors text-sm flex items-center justify-center gap-2">
                <i class="fas fa-arrow-left"></i> Volver a Iniciar Sesión
            </a>
        </div>
        
    </div>
</div>
@endsection