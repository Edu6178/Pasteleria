@extends('layouts.app')

@section('title', 'Crear Cuenta - Rosa de Sarón')

@section('content')
    <div class="flex items-center justify-center min-h-[80vh] bg-fondo-suave px-4 py-12">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl p-8 border-t-4 border-rosa-fuerte">

            <div class="text-center mb-8">
                <div class="bg-rosa-claro w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-rosa-fuerte">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <h2 class="font-serif text-3xl font-bold text-gray-800">Crea tu cuenta</h2>
                <p class="text-gray-500 text-sm mt-2">Únete a Rosa de Sarón y recibe ofertas exclusivas</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
                @csrf <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nombre(s)</label>
                        <input type="text" name="nombre" required placeholder="Ej. Juan" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Apellido Paterno</label>
                        <input type="text" name="apellido_p" required placeholder="Ej. Pérez" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="ejemplo@correo.com" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Contraseña</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Confirmar Contraseña</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition duration-200">
                    </div>
                </div>

                <!-- NUEVO: Checkbox Soy Empleado -->
                <div class="block mt-2 bg-pink-50 p-3 rounded-lg border border-pink-100">
                    <label for="soy_empleado" class="flex items-center cursor-pointer">
                        <input id="soy_empleado" type="checkbox" class="w-5 h-5 rounded border-gray-300 text-rosa-fuerte focus:ring-rosa-fuerte" name="soy_empleado">
                        <span class="ml-3 text-sm text-gray-700 font-bold">Soy trabajador de la pastelería <span class="text-rosa-fuerte text-xs font-normal block">(Requiere validación de tu gerente)</span></span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-lg px-4 py-3 mt-4 hover:bg-rosa-hover transition duration-300 shadow-md">
                    Crear Cuenta
                </button>
            </form>

            <p class="text-center text-gray-600 mt-8 text-sm">
                ¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="text-rosa-fuerte font-bold hover:underline">Inicia sesión</a>
            </p>
        </div>
    </div>
@endsection
