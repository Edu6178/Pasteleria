<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Cuenta;

class PerfilController extends Controller
{
    public function edit()
    {
        $cuenta = auth()->user();
        return view('perfil.edit', compact('cuenta'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $persona = $user->persona;

        // --- TRUCO ANTI-AUTOCOMPLETADO DEL NAVEGADOR ---
        // Los navegadores (Chrome, Edge, etc.) autocompletan contraseñas ocultas sin que el usuario se dé cuenta.
        // Si el navegador llenó la contraseña actual por accidente, o si enviaron puros espacios, la ignoramos.
        if ($request->filled('password')) {
            if (Hash::check($request->password, $user->password) || trim($request->password) === '') {
                $request->request->remove('password');
                $request->request->remove('password_confirmation');
            }
        }

        // 1. VALIDACIONES INTELIGENTES
        $reglas = [
            'nombre'     => 'required|string|max:100',
            'apellido_p' => 'required|string|max:100',
            'apellido_m' => 'nullable|string|max:100',
            'edad'       => 'nullable|numeric|min:18|max:99',
            'codigo_pais'=> 'required|string|max:5',
            'telefono'   => 'nullable|regex:/^[0-9]{10}$/',
            'correo'     => 'required|email|unique:cuentas,correo,' . $user->id,
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // 1.5 VALIDACIÓN CONDICIONAL DE CONTRASEÑA
        // Solo validamos la contraseña SI el usuario REALMENTE escribió una nueva
        if ($request->filled('password')) {
            $reglas['password'] = 'required|string|min:8|confirmed';
        }

        $request->validate($reglas);

        // 2. ARMADO DEL TELÉFONO (Código de país + Número)
        $telefonoCompleto = $persona->telefono;
        if ($request->filled('telefono')) {
            $telefonoCompleto = $request->codigo_pais . ' ' . $request->telefono;
        } elseif ($request->has('telefono') && empty($request->telefono)) {
            $telefonoCompleto = null;
        }

        // 3. ACTUALIZAR DATOS DE LA PERSONA
        $persona->update([
            'nombre'     => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => $request->apellido_m,
            'edad'       => $request->edad,
            'telefono'   => $telefonoCompleto
        ]);

        // 4. ACTUALIZAR CUENTA (Correo y Contraseña)
        $user->correo = $request->correo;

        // Solo actualizamos la contraseña si pasó los filtros y es realmente nueva
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 5. GESTIÓN DE LA FOTO DE PERFIL
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('perfiles', 'public');
        }

        $user->save();

        return back()->with('success', '¡Tus cambios se han guardado correctamente!');
    }
}
