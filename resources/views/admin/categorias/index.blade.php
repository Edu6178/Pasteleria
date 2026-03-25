@extends('layouts.panel')

@section('title', 'Categorías - Tulipanes')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Categorías de Pasteles</h2>
            <p class="text-gray-500 mt-1">Organiza tu catálogo por tipos (Ej. Tradicionales, Gourmet, Gelatinas).</p>
        </div>
        <!-- Botón para abrir el Modal -->
        <button onclick="abrirModal('crear')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-md shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-2 shrink-0">
            <i class="fas fa-plus-circle"></i> Agregar Categoría
        </button>
    </div>

    <!-- Mensajes de Éxito -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Mensajes de Error -->
    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-2xl mb-6 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-exclamation-triangle text-xl"></i>
                <span class="font-bold">¡Oops! Hubo un problema:</span>
            </div>
            <ul class="list-disc list-inside text-sm ml-6 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- NUEVO: Barra de Búsqueda y Filtro -->
    <div class="bg-white p-4 rounded-3xl shadow-sm border border-pink-50 mb-6 max-w-4xl flex items-center">
        <div class="relative w-full md:w-96">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-rosa-fuerte/50"></i>
            <input type="text" id="buscadorCategorias" onkeyup="filtrarCategorias()" placeholder="Buscar categoría rápida..." class="w-full pl-11 pr-4 py-2.5 rounded-full bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors text-sm text-gray-700">
        </div>
        <div class="ml-4 text-xs font-bold text-gray-400 uppercase tracking-widest hidden md:block">
            <i class="fas fa-filter mr-1"></i> Filtro Activo
        </div>
    </div>

    <!-- Tabla de Categorías -->
    <div class="bg-white rounded-3xl shadow-sm border border-pink-50 overflow-hidden max-w-4xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                <tr class="bg-fondo-suave text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-bold rounded-tl-lg w-20">ID</th>
                    <th class="px-6 py-4 font-bold">Nombre de la Categoría</th>
                    <th class="px-6 py-4 font-bold text-center rounded-tr-lg w-32">Acciones</th>
                </tr>
                </thead>
                <!-- Le agregamos el ID 'tablaCategorias' al body de la tabla para buscar aquí adentro -->
                <tbody id="tablaCategorias" class="text-sm divide-y divide-pink-50">
                @forelse($categorias as $categoria)
                    <tr class="hover:bg-fondo-suave/50 transition-colors group item-categoria">
                        <td class="px-6 py-4 font-bold text-gray-400">#{{ $categoria->id }}</td>
                        <td class="px-6 py-4 font-bold text-gray-700 nombre-cat">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-rosa-claro text-rosa-fuerte flex items-center justify-center shrink-0">
                                    <i class="fas fa-tags text-xs"></i>
                                </div>
                                <span>{{ $categoria->tipo_categoria }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 flex justify-center gap-2">
                            <!-- Botón Editar -->
                            <button onclick="abrirModal('editar', {{ $categoria->id }}, '{{ addslashes($categoria->tipo_categoria) }}')" class="w-8 h-8 rounded-xl bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-200 transition-colors shadow-sm">
                                <i class="fas fa-edit"></i>
                            </button>

                            <!-- Botón Eliminar -->
                            <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta categoría? Si tiene pasteles asignados podría haber problemas.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-200 transition-colors shadow-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr id="filaVacia">
                        <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                            <div class="bg-fondo-suave w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-list text-3xl text-rosa-fuerte/50"></i>
                            </div>
                            <p class="font-bold">Aún no hay categorías creadas.</p>
                            <p class="text-sm mt-1">Agrega tu primera categoría para organizar tus pasteles.</p>
                        </td>
                    </tr>
                @endforelse

                <!-- Fila oculta que se muestra si la búsqueda no coincide con nada -->
                <tr id="sinResultados" class="hidden">
                    <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                        <i class="fas fa-search text-2xl mb-2 text-gray-300"></i>
                        <p class="font-bold">No se encontraron categorías con esa búsqueda.</p>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL POP-UP PARA CREAR/EDITAR -->
    <div id="modalCategoria" class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl transform scale-95 transition-transform" id="modalContent">

            <div class="flex justify-between items-center mb-6 border-b border-pink-50 pb-4">
                <h3 class="font-serif text-2xl font-bold text-gray-800" id="modalTitle">Nueva Categoría</h3>
                <button onclick="cerrarModal()" class="text-gray-400 hover:text-rosa-fuerte bg-gray-50 hover:bg-rosa-claro w-8 h-8 rounded-full transition-colors flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="formCategoria" action="{{ route('admin.categorias.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="metodoForm" value="POST">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Nombre de la Categoría</label>
                    <input type="text" name="tipo_categoria" id="inputNombre" required placeholder="Ej. Línea Gourmet" class="w-full px-4 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:bg-white focus:outline-none transition-colors">
                </div>

                <button type="submit" class="w-full bg-rosa-fuerte text-white font-bold rounded-2xl px-4 py-3.5 mt-6 hover:bg-rosa-hover transition-colors shadow-md shadow-pink-200">
                    Guardar Categoría
                </button>
            </form>
        </div>
    </div>

    <!-- SCRIPTS MÁGICOS -->
    <script>
        // --- 1. SCRIPT DE BÚSQUEDA EN TIEMPO REAL ---
        function filtrarCategorias() {
            let input = document.getElementById("buscadorCategorias");
            let filtro = input.value.toLowerCase();
            let tabla = document.getElementById("tablaCategorias");
            let filas = tabla.getElementsByClassName("item-categoria");
            let msjSinResultados = document.getElementById("sinResultados");
            let encontrados = 0;

            for (let i = 0; i < filas.length; i++) {
                // Obtenemos la celda donde está el nombre (usamos la clase nombre-cat)
                let celdaNombre = filas[i].getElementsByClassName("nombre-cat")[0];

                if (celdaNombre) {
                    let texto = celdaNombre.textContent || celdaNombre.innerText;

                    // Si el texto incluye lo que escribimos, mostramos la fila
                    if (texto.toLowerCase().indexOf(filtro) > -1) {
                        filas[i].style.display = "";
                        encontrados++;
                    } else {
                        // Si no coincide, la ocultamos
                        filas[i].style.display = "none";
                    }
                }
            }

            // Mostrar el mensaje "No se encontraron..." si todo se ocultó
            if (encontrados === 0 && filas.length > 0) {
                msjSinResultados.classList.remove("hidden");
            } else {
                msjSinResultados.classList.add("hidden");
            }
        }

        // --- 2. SCRIPT DEL MODAL (CRUD) ---
        const modal = document.getElementById('modalCategoria');
        const form = document.getElementById('formCategoria');
        const metodo = document.getElementById('metodoForm');
        const titulo = document.getElementById('modalTitle');
        const inputNombre = document.getElementById('inputNombre');

        function abrirModal(modo, id = null, nombre = '') {
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (modo === 'crear') {
                titulo.innerText = 'Agregar Categoría';
                form.action = "{{ route('admin.categorias.store') }}";
                metodo.value = 'POST';
                inputNombre.value = '';
            } else {
                titulo.innerText = 'Editar Categoría';
                form.action = `/admin/categorias/${id}`;
                metodo.value = 'PUT';
                inputNombre.value = nombre;
            }
        }

        function cerrarModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
