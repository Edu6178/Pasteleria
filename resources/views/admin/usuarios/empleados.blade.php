@extends('layouts.panel')

@section('title', 'Empleados - Tulipanes')

@section('content')
    <div class="mb-8">
        <h2 class="font-serif text-3xl font-bold text-gray-800">Plantilla de Empleados</h2>
        <p class="text-gray-500 mt-1">Gestiona al personal que tiene acceso activo al sistema de la pastelería.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Barra de Búsqueda -->
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 max-w-6xl flex items-center">
        <div class="relative w-full md:w-1/2">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
            <input type="text" id="buscadorUsuarios" onkeyup="filtrarUsuarios()" placeholder="Buscar empleado por nombre o correo..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-6xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Empleado</th>
                    <th class="px-6 py-4 font-bold">Correo Electrónico</th>
                    <th class="px-6 py-4 font-bold text-center">Encargado</th>
                    <th class="px-6 py-4 font-bold text-center">Estado</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Acciones</th>
                </tr>
                </thead>
                <tbody id="tablaUsuarios" class="text-sm divide-y divide-pink-50">
                @forelse($empleados as $cuenta)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group item-usuario">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 shadow-sm border border-purple-200">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-700 nombre-user">
                                        @if($cuenta->persona)
                                            {{ $cuenta->persona->nombre }} {{ $cuenta->persona->apellido_p }}
                                        @else
                                            {{ $cuenta->username }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400">Username: {{ $cuenta->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-600 correo-user">
                            <i class="fas fa-envelope text-gray-400 mr-1"></i> {{ $cuenta->correo }}
                        </td>
                        
                        <!-- NUEVA COLUMNA: ENCARGADO -->
                        <td class="px-6 py-4 text-center">
                            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                                {{ $cuenta->tipoTrabajador->nombre_tipo ?? '#' }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200">
                                <i class="fas fa-check-circle mr-1 text-[10px]"></i> Aprobado
                            </span>
                        </td>
                        <td class="px-6 py-4 flex justify-center gap-2">
                            <form action="{{ route('admin.usuarios.destroy', $cuenta->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar a este empleado y revocarle el acceso permanentemente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2 rounded-xl font-bold transition-colors shadow-sm flex items-center gap-2" title="Despedir / Eliminar">
                                    <i class="fas fa-user-minus"></i> <span class="hidden md:inline">Dar de baja</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr id="filaVacia">
                        <!-- Ajuste de colspan a 5 -->
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-tie text-3xl text-purple-500/50"></i>
                            </div>
                            <p class="font-bold text-lg text-gray-600">No hay empleados activos.</p>
                            <p class="text-sm mt-1">Aprueba solicitudes pendientes para que aparezcan aquí.</p>
                        </td>
                    </tr>
                @endforelse

                <tr id="sinResultados" class="hidden">
                    <!-- Ajuste de colspan a 5 -->
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                        <i class="fas fa-search-minus text-3xl mb-3 text-gray-300"></i>
                        <p class="font-bold">No se encontraron empleados con esa búsqueda.</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Script del Buscador -->
    <script>
        function filtrarUsuarios() {
            let filtro = document.getElementById("buscadorUsuarios").value.toLowerCase();
            let filas = document.getElementsByClassName("item-usuario");
            let msjSinResultados = document.getElementById("sinResultados");
            let encontrados = 0;

            for (let i = 0; i < filas.length; i++) {
                let nombre = filas[i].getElementsByClassName("nombre-user")[0].innerText.toLowerCase();
                let correo = filas[i].getElementsByClassName("correo-user")[0].innerText.toLowerCase();

                if (nombre.includes(filtro) || correo.includes(filtro)) {
                    filas[i].style.display = "";
                    encontrados++;
                } else {
                    filas[i].style.display = "none";
                }
            }
            if (encontrados === 0 && filas.length > 0) { msjSinResultados.classList.remove("hidden"); }
            else { msjSinResultados.classList.add("hidden"); }
        }
    </script>
@endsection