@extends('layouts.panel')

@section('title', 'Solicitudes Pendientes - Tulipanes')

@section('content')
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Solicitudes de Empleados</h2>
            <p class="text-gray-500 mt-1">Revisa y aprueba a los nuevos trabajadores para que puedan acceder al sistema.</p>
        </div>
    </div>

    <!-- Mensajes de Éxito -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-5xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg">Usuario / Empleado</th>
                    <th class="px-6 py-4 font-bold">Correo Electrónico</th>
                    <th class="px-6 py-4 font-bold text-center">Rol Solicitado</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg w-48">Acciones</th>
                </tr>
                </thead>
                <tbody class="text-sm divide-y divide-pink-50">
                @forelse($pendientes as $cuenta)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center shrink-0 shadow-sm border border-pink-100">
                                    <i class="fas fa-user-clock"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-700">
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
                        <td class="px-6 py-4 font-medium text-gray-600">
                            {{ $cuenta->correo }}
                        </td>
                        <td class="px-6 py-4 text-center">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200">
                                    <i class="fas fa-hourglass-half mr-1 text-[10px]"></i> Empleado
                                </span>
                        </td>
                        <td class="px-6 py-4 flex justify-center gap-2">
                            <!-- Botón Aprobar -->
                            <form action="{{ route('admin.empleados.aprobar', $cuenta->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-100 hover:bg-green-200 text-green-700 px-4 py-2 rounded-xl font-bold transition-colors shadow-sm flex items-center gap-2" title="Aprobar Acceso">
                                    <i class="fas fa-check"></i> <span class="hidden md:inline">Aprobar</span>
                                </button>
                            </form>

                            <!-- Botón Rechazar -->
                            <form action="{{ route('admin.empleados.rechazar', $cuenta->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas rechazar y eliminar permanentemente esta solicitud?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 px-4 py-2 rounded-xl font-bold transition-colors shadow-sm flex items-center gap-2" title="Rechazar y Eliminar">
                                    <i class="fas fa-times"></i> <span class="hidden md:inline">Rechazar</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                            <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-check-double text-3xl text-green-500/50"></i>
                            </div>
                            <p class="font-bold text-lg text-gray-600">¡Todo al día!</p>
                            <p class="text-sm mt-1">No hay solicitudes de empleados pendientes de aprobación.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
