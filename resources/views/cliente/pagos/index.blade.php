@extends('layouts.panel')

@section('title', 'Métodos de Pago - Tulipanes')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div>
            <h2 class="font-serif text-3xl font-bold text-gray-800">Métodos de Pago</h2>
            <p class="text-gray-500 mt-1">Gestiona tus tarjetas para compras más rápidas y seguras.</p>
        </div>
        <button onclick="document.getElementById('modalTarjeta').classList.remove('hidden')" class="bg-rosa-fuerte text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Agregar Tarjeta
        </button>
    </div>

    <!-- Alertas de Éxito y Error del Backend -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 border border-green-200 shadow-sm">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 text-red-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 border border-red-200 shadow-sm">
            <i class="fas fa-exclamation-triangle text-xl"></i>
            <span class="font-bold">{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Bucle dinámico para mostrar tarjetas de la BD -->
        @forelse($tarjetas as $tarjeta)
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-[2rem] p-6 text-white shadow-xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full"></div>
            <div class="absolute -right-12 -bottom-12 w-32 h-32 bg-white/5 rounded-full"></div>
            
            <div class="relative z-10">
                <div class="flex justify-between items-center mb-8">
                    <i class="fas fa-microchip text-3xl text-yellow-400/80"></i>
                    <!-- Asignar logo dependiendo si empieza con 4 (Visa) o 5 (Mastercard) -->
                    @if(in_array(substr($tarjeta->terminacion, 0, 1), ['4']))
                        <i class="fab fa-cc-visa text-4xl text-white/80"></i>
                    @elseif(in_array(substr($tarjeta->terminacion, 0, 1), ['5']))
                        <i class="fab fa-cc-mastercard text-4xl text-white/80"></i>
                    @else
                        <i class="fas fa-credit-card text-3xl text-white/80"></i>
                    @endif
                </div>
                
                <p class="font-mono text-xl tracking-widest mb-2 opacity-90">**** **** **** {{ $tarjeta->terminacion }}</p>
                
                <div class="flex justify-between items-end mt-4">
                    <div>
                        <p class="text-[8px] uppercase tracking-widest opacity-50 mb-1">Titular</p>
                        <p class="font-bold text-sm tracking-wide uppercase">{{ $tarjeta->nombre_tarjeta }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Botón Eliminar Funcional -->
            <form action="{{ route('cliente.metodos_pago.destroy', $tarjeta->id) }}" method="POST" class="absolute top-4 right-4 z-20">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar esta tarjeta?')" class="text-white/50 hover:text-red-400 opacity-0 group-hover:opacity-100 transition-all">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-2 bg-white rounded-[2rem] p-8 border border-dashed border-pink-200 text-center text-gray-400">
                <i class="fas fa-wallet text-4xl mb-3 text-pink-200"></i>
                <p class="font-bold">No tienes tarjetas guardadas.</p>
                <p class="text-sm">Agrega una para facilitar tus próximas compras.</p>
            </div>
        @endforelse

        <!-- Botón para agregar nueva tarjeta -->
        <button onclick="document.getElementById('modalTarjeta').classList.remove('hidden')" class="bg-fondo-suave border-2 border-dashed border-pink-200 rounded-[2rem] p-6 flex flex-col items-center justify-center text-gray-400 hover:text-rosa-fuerte hover:border-rosa-fuerte hover:bg-rosa-claro/20 transition-all min-h-[200px]">
            <i class="fas fa-plus-circle text-4xl mb-3"></i>
            <span class="font-bold">Añadir nueva tarjeta</span>
        </button>
    </div>
</div>

<!-- Modal para Agregar Tarjeta -->
<div id="modalTarjeta" class="hidden fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl relative">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-serif text-2xl font-bold text-gray-800">Nueva Tarjeta</h3>
            <button type="button" onclick="document.getElementById('modalTarjeta').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form id="formTarjeta" action="{{ route('cliente.metodos_pago.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- CONTENEDOR DE ERROR EN TIEMPO REAL -->
            <div id="jsErrorBox" class="hidden bg-red-50 text-red-600 text-xs font-bold p-3 rounded-xl border border-red-100 text-center"></div>

            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Nombre en la tarjeta</label>
                <!-- pattern restringe nativamente a letras y espacios -->
                <input type="text" id="titular" name="nombre_tarjeta" required autocomplete="off" class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-bold uppercase">
            </div>
            
            <div>
                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Número de tarjeta</label>
                <div class="relative">
                    <input type="text" id="numero_tarjeta" name="numero_tarjeta" placeholder="0000 0000 0000 0000" maxlength="19" required autocomplete="off" class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono tracking-widest">
                    <i id="cardIcon" class="far fa-credit-card absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 mt-0.5 text-lg"></i>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">Expiración</label>
                    <input type="text" id="expiracion" name="expiracion" placeholder="MM/AA" maxlength="5" required autocomplete="off" class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono text-center">
                </div>
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest ml-1">CVV</label>
                    <input type="password" id="cvv" name="cvv" placeholder="•••" maxlength="4" required autocomplete="off" class="w-full px-5 py-3 rounded-2xl bg-fondo-suave border border-pink-100 focus:border-rosa-fuerte focus:outline-none mt-1 text-gray-700 font-mono text-center tracking-widest">
                </div>
            </div>

            <div class="pt-4 flex items-center gap-2 text-xs text-gray-400 font-bold mb-4">
                <i class="fas fa-lock text-green-500"></i> Tus datos están protegidos con encriptación segura.
            </div>

            <button type="submit" class="w-full bg-rosa-fuerte text-white py-4 rounded-2xl font-bold shadow-lg shadow-pink-100 hover:bg-rosa-hover transition-all">
                Guardar Tarjeta
            </button>
        </form>
    </div>
</div>

<!-- SCRIPTS DE FORMATEO EN TIEMPO REAL -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const titularInput = document.getElementById('titular');
        const numeroInput = document.getElementById('numero_tarjeta');
        const expInput = document.getElementById('expiracion');
        const cvvInput = document.getElementById('cvv');
        const cardIcon = document.getElementById('cardIcon');
        const formTarjeta = document.getElementById('formTarjeta');
        const jsErrorBox = document.getElementById('jsErrorBox');

        // 1. Bloquear números en el Nombre del Titular
        titularInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
        });

        // 2. Formatear Número de Tarjeta (4 en 4) y detectar Visa/Mastercard
        numeroInput.addEventListener('input', function(e) {
            let valor = this.value.replace(/\D/g, ''); // Quitar todo lo que no sea número
            
            // Detectar marca para cambiar el iconito dinámicamente
            if(valor.startsWith('4')) {
                cardIcon.className = "fab fa-cc-visa absolute right-4 top-1/2 transform -translate-y-1/2 text-blue-600 mt-0.5 text-2xl";
            } else if(valor.startsWith('5')) {
                cardIcon.className = "fab fa-cc-mastercard absolute right-4 top-1/2 transform -translate-y-1/2 text-orange-500 mt-0.5 text-2xl";
            } else {
                cardIcon.className = "far fa-credit-card absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 mt-0.5 text-lg";
            }

            // Poner espacio cada 4 dígitos
            if (valor.length > 0) {
                valor = valor.match(/.{1,4}/g).join(' ');
            }
            this.value = valor;
        });

        // 3. Formatear Expiración (MM/AA)
        expInput.addEventListener('input', function(e) {
            let valor = this.value.replace(/\D/g, '');
            if (valor.length >= 3) {
                valor = valor.substring(0, 2) + '/' + valor.substring(2, 4);
            }
            this.value = valor;
        });

        // 4. Bloquear letras en CVV
        cvvInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });

        // 5. VALIDACIÓN FINAL ANTES DE ENVIAR AL SERVIDOR
        formTarjeta.addEventListener('submit', function(e) {
            jsErrorBox.classList.add('hidden');
            let errores = [];

            // Validar longitud tarjeta (16 dígitos sin contar espacios)
            const numReal = numeroInput.value.replace(/\s/g, '');
            if (numReal.length !== 16) {
                errores.push("El número de tarjeta debe tener exactamente 16 dígitos.");
            }

            // Validar Fecha MM/AA lógicamente
            if (expInput.value.length === 5) {
                const mes = parseInt(expInput.value.substring(0, 2));
                const anio = parseInt(expInput.value.substring(3, 5));
                const anioActual = parseInt(new Date().getFullYear().toString().substring(2, 4));

                if (mes < 1 || mes > 12) errores.push("El mes de expiración es inválido.");
                if (anio < anioActual) errores.push("La tarjeta ya está expirada.");
            } else {
                errores.push("El formato de expiración debe ser MM/AA.");
            }

            // Validar CVV
            if (cvvInput.value.length < 3) {
                errores.push("El CVV debe ser de 3 o 4 dígitos.");
            }

            // Si hay errores, detener el formulario y mostrarlos
            if (errores.length > 0) {
                e.preventDefault(); // Detiene el envío
                jsErrorBox.innerHTML = errores.join('<br>');
                jsErrorBox.classList.remove('hidden');
            }
        });
    });
</script>
@endsection