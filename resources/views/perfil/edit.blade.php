@extends('layouts.panel')

@section('title', 'Mi Perfil - Tulipanes')

@section('content')

    @php
        // Extraemos el código de país y el teléfono (Ej: de "+52 5512345678" a "+52" y "5512345678")
        $telefonoStr = old('telefono', auth()->user()->persona->telefono ?? '');
        $codigoPaisActual = '+52';
        $soloNumero = $telefonoStr;

        if (str_contains($telefonoStr, ' ')) {
            $partes = explode(' ', $telefonoStr, 2);
            $codigoPaisActual = $partes[0];
            $soloNumero = $partes[1];
        }
    @endphp

    <div class="max-w-5xl mx-auto">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h2 class="font-serif text-3xl font-bold text-gray-800">Mi Perfil</h2>
                <p class="text-gray-500 mt-1">Personaliza tu cuenta y mantén tus datos actualizados.</p>
            </div>
            <span class="bg-rosa-claro text-rosa-fuerte px-4 py-2 rounded-full font-bold text-xs uppercase">
            Rol: {{ auth()->user()->rol->nombre_rol ?? 'Usuario' }}
        </span>
        </div>

        <!-- Mensaje de Éxito -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
                <i class="fas fa-check-circle text-xl"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- CAJA DE ERRORES -->
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-2xl mb-6 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                    <span class="font-bold">¡Oops! Revisa los siguientes campos:</span>
                </div>
                <ul class="list-disc list-inside text-sm ml-6 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf
            @method('PUT')

            <!-- Columna Izquierda: Foto -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-pink-50 text-center">
                    <div class="relative w-40 h-40 mx-auto mb-6">
                        <img id="preview" src="{{ auth()->user()->foto ? asset('storage/'.auth()->user()->foto) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->persona->nombre ?? auth()->user()->username).'&background=FDE2EF&color=E1007E&size=128' }}"
                             class="w-full h-full object-cover rounded-full border-4 border-rosa-claro shadow-md bg-white">

                        <label class="absolute bottom-0 right-0 bg-rosa-fuerte text-white w-12 h-12 rounded-full flex items-center justify-center cursor-pointer hover:bg-rosa-hover transition-all shadow-lg border-4 border-white">
                            <i class="fas fa-camera text-lg"></i>
                            <input type="file" name="foto" class="hidden" onchange="previewImage(event); document.getElementById('btn-submit-profile').classList.add('animate-pulse');">
                        </label>
                    </div>
                    <h4 class="font-bold text-gray-800 text-xl">{{ auth()->user()->persona->nombre ?? auth()->user()->username }}</h4>
                    <p class="text-xs text-gray-400 uppercase tracking-widest font-black mt-1">Avatar de cuenta</p>
                    <p class="text-[10px] text-gray-400 mt-4 italic">Solo cambia tu foto y presiona Guardar. No necesitas rellenar la contraseña.</p>
                </div>
            </div>

            <!-- Columna Derecha: Formulario -->
            <div class="lg:col-span-2 space-y-6">

                <!-- TARJETA: INFORMACIÓN PERSONAL -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-pink-50">
                    <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center gap-2">
                        <i class="fas fa-user-edit text-rosa-fuerte"></i> Información Personal
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nombre(s) <span class="text-red-400">*</span></label>
                            <input type="text" name="nombre" value="{{ old('nombre', auth()->user()->persona->nombre ?? '') }}" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 focus:border-rosa-fuerte outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Apellido Paterno <span class="text-red-400">*</span></label>
                            <input type="text" name="apellido_p" value="{{ old('apellido_p', auth()->user()->persona->apellido_p ?? '') }}" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 focus:border-rosa-fuerte outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Apellido Materno <span class="text-gray-400 font-normal text-[10px]">(Opcional)</span></label>
                            <input type="text" name="apellido_m" value="{{ old('apellido_m', auth()->user()->persona->apellido_m ?? '') }}" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 focus:border-rosa-fuerte outline-none transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Edad <span class="text-gray-400 font-normal text-[10px]">(Opcional)</span></label>
                            <input type="number" name="edad" value="{{ old('edad', auth()->user()->persona->edad ?? '') }}" min="18" max="99" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 focus:border-rosa-fuerte outline-none transition-colors">
                        </div>

                        <!-- TELÉFONO CON LADA INTERNACIONAL -->
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">WhatsApp / Teléfono</label>
                            <div class="flex">
                                <select name="codigo_pais" class="bg-fondo-suave border border-pink-50 border-r-0 rounded-l-xl px-3 py-3 focus:outline-none focus:border-rosa-fuerte text-gray-600 font-bold transition-colors">
                                    <option value="+52" {{ $codigoPaisActual == '+52' ? 'selected' : '' }}>🇲🇽 +52</option>
                                    <option value="+1" {{ $codigoPaisActual == '+1' ? 'selected' : '' }}>🇺🇸 +1</option>
                                    <option value="+34" {{ $codigoPaisActual == '+34' ? 'selected' : '' }}>🇪🇸 +34</option>
                                    <option value="+54" {{ $codigoPaisActual == '+54' ? 'selected' : '' }}>🇦🇷 +54</option>
                                    <option value="+57" {{ $codigoPaisActual == '+57' ? 'selected' : '' }}>🇨🇴 +57</option>
                                    <option value="+51" {{ $codigoPaisActual == '+51' ? 'selected' : '' }}>🇵🇪 +51</option>
                                    <option value="+56" {{ $codigoPaisActual == '+56' ? 'selected' : '' }}>🇨🇱 +56</option>
                                </select>
                                <input type="text" name="telefono" value="{{ old('telefono', $soloNumero) }}" placeholder="10 dígitos" class="w-full px-4 py-3 rounded-r-xl bg-fondo-suave border border-pink-50 focus:border-rosa-fuerte outline-none transition-colors border-l-0">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TARJETA: SEGURIDAD -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-pink-50 relative overflow-hidden">
                    <h3 class="text-lg font-bold text-gray-700 mb-2 flex items-center gap-2 relative z-10">
                        <i class="fas fa-lock text-rosa-fuerte"></i> Seguridad y Acceso
                    </h3>
                    <p class="text-xs text-gray-500 mb-6 relative z-10 border-b border-gray-100 pb-4">Dejar los campos de contraseña en blanco si no deseas cambiarla.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 relative z-10">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Correo Electrónico <span class="text-red-400">*</span></label>
                            <!-- Agregamos autocomplete="off" al correo para evitar que Chrome lo detecte como login -->
                            <input type="email" name="correo" autocomplete="off" value="{{ old('correo', auth()->user()->correo) }}" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 outline-none focus:border-rosa-fuerte transition-colors">
                        </div>

                        <!-- Campo Contraseña con OJO y Autocomplete -->
                        <div class="relative">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nueva Contraseña</label>
                            <input type="password" name="password" id="pass" placeholder="Mínimo 8 caracteres" autocomplete="new-password" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 outline-none focus:border-rosa-fuerte transition-colors">
                            <button type="button" onclick="togglePassword('pass', 'eye1')" class="absolute right-4 top-9 text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                                <i id="eye1" class="fas fa-eye-slash"></i>
                            </button>
                        </div>

                        <!-- Confirmación con Autocomplete -->
                        <div class="relative">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Confirmar Contraseña</label>
                            <input type="password" name="password_confirmation" id="pass_conf" placeholder="Repite la contraseña" autocomplete="new-password" class="w-full px-5 py-3 rounded-xl bg-fondo-suave border border-pink-50 outline-none focus:border-rosa-fuerte transition-colors">
                            <button type="button" onclick="togglePassword('pass_conf', 'eye2')" class="absolute right-4 top-9 text-gray-400 hover:text-rosa-fuerte transition-colors focus:outline-none">
                                <i id="eye2" class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" id="btn-submit-profile" class="bg-rosa-fuerte text-white px-10 py-4 rounded-2xl font-bold shadow-lg shadow-pink-200 hover:bg-rosa-hover transition-all flex items-center gap-3">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Vista previa de la imagen al seleccionarla
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('preview');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // Lógica del "Ojito" para ver contraseña
        function togglePassword(inputId, eyeId) {
            const input = document.getElementById(inputId);
            const eye = document.getElementById(eyeId);

            if (input.type === "password") {
                input.type = "text";
                eye.classList.replace('fa-eye-slash', 'fa-eye');
                eye.classList.add('text-rosa-fuerte');
            } else {
                input.type = "password";
                eye.classList.replace('fa-eye', 'fa-eye-slash');
                eye.classList.remove('text-rosa-fuerte');
            }
        }
    </script>
@endsection
