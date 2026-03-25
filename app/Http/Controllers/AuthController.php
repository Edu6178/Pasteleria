<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Cuenta;
use App\Models\Persona;
use App\Models\Rol;

class AuthController extends Controller
{
    // 1. PROCESAR LOGIN
    public function ingresar(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        $credenciales = [
            'correo' => $request->correo,
            'password' => $request->password
        ];

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            $cuenta = Auth::user();

            // SEGURIDAD: Si es empleado y no está aprobado, lo sacamos al login de nuevo
            if (strtolower($cuenta->rol->nombre_rol) === 'empleado' && $cuenta->aprobado == 0) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'correo' => 'Tu cuenta de empleado aún está en revisión por un administrador.',
                ]);
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'correo' => 'El correo o la contraseña son incorrectos.',
        ])->withInput($request->only('correo'));
    }

    // 2. PROCESAR REGISTRO
    public function registrar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo',
            'password' => 'required|min:3|confirmed'
        ]);

        // Verificamos si marcó la casilla
        $esEmpleado = $request->has('soy_empleado');

        // Buscamos los roles en la base de datos
        $rolID = 1; // Por defecto Cliente
        if ($esEmpleado) {
            $rolEmpleado = Rol::where('nombre_rol', 'Empleado')->first();
            $rolID = $rolEmpleado ? $rolEmpleado->id : 2;
        } else {
            $rolCliente = Rol::where('nombre_rol', 'Cliente')->first();
            $rolID = $rolCliente ? $rolCliente->id : 1;
        }

        $persona = Persona::create([
            'nombre' => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => '',
            'telefono' => null
        ]);

        $cuenta = Cuenta::create([
            'correo' => $request->correo,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'username' => explode('@', $request->correo)[0] . rand(100,999),
            'rol_id' => $rolID,
            'persona_id' => $persona->id,
            'aprobado' => $esEmpleado ? 0 : 1 // Si es empleado entra bloqueado (0)
        ]);

        Auth::login($cuenta);

        // REDIRECCIÓN MÁGICA
        if ($esEmpleado) {
            return redirect()->route('pendiente.aprobacion');
        }

        return redirect()->route('dashboard');
    }

    // 3. CERRAR SESIÓN
    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
