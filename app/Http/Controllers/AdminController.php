<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Cuenta;
use App\Models\Persona;

class AdminController extends Controller
{
    // --- PERFIL ---
    public function perfil()
    {
        $cuenta = Auth::user();
        return view('admin.perfil', compact('cuenta'));
    }

    public function perfilUpdate(Request $request)
    {
        $cuenta = Auth::user();
        $persona = $cuenta->persona;

        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo,' . $cuenta->id,
            'password' => 'nullable|min:6|confirmed'
        ]);

        // Actualizar datos de Persona
        $persona->update([
            'nombre' => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => $request->apellido_m,
            'telefono' => $request->telefono,
        ]);

        // Actualizar datos de Cuenta
        $cuenta->correo = $request->correo;
        if ($request->filled('password')) {
            $cuenta->password = Hash::make($request->password);
        }
        $cuenta->save();

        return back()->with('success', '¡Tu perfil ha sido actualizado correctamente!');
    }

    // --- CONFIGURACIÓN ---
    public function configuracion()
    {
        // Aquí podrías cargar datos de una tabla 'settings'. 
        // Por ahora lo haremos con datos de ejemplo o variables de entorno.
        return view('admin.configuracion');
    }

    public function configuracionUpdate(Request $request)
    {
        // Lógica para guardar en tabla 'settings' o archivo de config
        return back()->with('success', 'Ajustes del sistema guardados con éxito.');
    }
}