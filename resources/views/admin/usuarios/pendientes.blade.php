@extends('layouts.panel')

@section('title', 'Solicitudes Pendientes - Tulipanes')

@section('content')
<div class="mb-8">
    <h2 class="font-serif text-3xl font-bold text-gray-800">Solicitudes de Acceso</h2>
    <p class="text-gray-500 mt-1">Asigna un puesto de trabajo antes de aprobar a los nuevos empleados.</p>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
        <i class="fas fa-check-circle text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-5xl">
    <table class="w-full text-left">
        <thead class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-6 py-4 font-bold rounded-tl-lg">Usuario</th>
                <th class="px-6 py-4 font-bold">Correo Electrónico</th>
                <th class="px-6 py-4 font-bold text-center rounded-tr-lg">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-pink-50">
            @forelse($pendientes as $cuenta)
            <tr class="hover:bg-fondo-suave/50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center shadow-sm">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <span class="font-bold text-gray-700">{{ $cuenta->username }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $cuenta->correo }}</td>
                <td class="px-6 py-4 text-center">
                    <!-- Botón que abre el modal -->
                    <button onclick="abrirModalAprobar({{ $cuenta->id }}, '{{ $cuenta->username }}')" class="bg-green-100 hover:bg-green-200 text-green-700 px-4 py-2 rounded-xl font-bold transition-all shadow-sm">
                        <i class="fas fa-user-check mr-2"></i>Asignar y Aprobar
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                    <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-double text-3xl text-green-500/50"></i>
                    </div>
                    <p class="font-bold text-lg text-gray-600">¡Todo al día!</p>
                    <p class="text-sm mt-1">No hay solicitudes pendientes en este momento.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- MODAL DE SELECCIÓN DE PUESTO -->
<div id="modalPuesto" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transform scale-95 transition-transform">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Aprobar a <span id="nombreUser" class="text-rosa-fuerte"></span></h3>
        <p class="text-gray-500 text-sm mb-6">Selecciona el área donde trabajará este empleado:</p>

        <form id="formAprobar" method="POST">
            @csrf
            <div class="space-y-4 max-h-60 overflow-y-auto pr-2">
                @foreach($tipos as $tipo)
                <label class="flex items-center gap-3 p-4 rounded-2xl border border-pink-100 cursor-pointer hover:bg-pink-50 transition-all group">
                    <input type="radio" name="tipo_trabajador_id" value="{{ $tipo->id }}" class="w-5 h-5 text-rosa-fuerte focus:ring-rosa-fuerte" required>
                    <span class="font-bold text-gray-700 group-hover:text-rosa-fuerte">{{ $tipo->nombre_tipo }}</span>
                </label>
                @endforeach
            </div>

            <div class="flex gap-3 mt-8">
                <button type="button" onclick="cerrarModal()" class="flex-1 py-3 font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Cancelar</button>
                <button type="submit" class="flex-1 py-3 font-bold text-white bg-rosa-fuerte hover:bg-rosa-hover rounded-xl shadow-md transition-colors">Confirmar</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalAprobar(id, nombre) {
        document.getElementById('nombreUser').innerText = nombre;
        // Asignamos la ruta de aprobación que tienes en tu web.php
        document.getElementById('formAprobar').action = `/admin/aprobar-empleado/${id}`;
        document.getElementById('modalPuesto').classList.remove('hidden');
        document.getElementById('modalPuesto').classList.add('flex');
    }
    function cerrarModal() {
        document.getElementById('modalPuesto').classList.add('hidden');
        document.getElementById('modalPuesto').classList.remove('flex');
    }
</script>
@endsection