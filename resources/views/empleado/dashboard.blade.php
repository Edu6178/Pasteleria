@extends('layouts.panel')

@section('title', 'Panel de Empleado - Tulipanes')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Panel de Empleado</h2>
        <p class="text-gray-500 mt-1">Revisa las órdenes que debes preparar hoy.</p>
    </div>

    <!-- Tarjetas de Trabajo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-14 h-14 bg-yellow-100 text-yellow-500 rounded-2xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Por Preparar</p>
                <p class="text-3xl font-serif font-bold text-gray-800">5</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-100 text-blue-500 rounded-2xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-box-open"></i>
            </div>
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">En Empaque</p>
                <p class="text-3xl font-serif font-bold text-gray-800">2</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-pink-50 flex items-center gap-4">
            <div class="w-14 h-14 bg-green-100 text-green-500 rounded-2xl flex items-center justify-center text-2xl shadow-sm">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-wider">Listos Hoy</p>
                <p class="text-3xl font-serif font-bold text-gray-800">8</p>
            </div>
        </div>
    </div>
@endsection
