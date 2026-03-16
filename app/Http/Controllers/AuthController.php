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
        // Validamos que vengan los datos
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        // Intentamos iniciar sesión
        $credenciales = [
            'correo' => $request->correo,
            'password' => $request->password
        ];

        // Auth::attempt busca en tu tabla 'cuentas'
        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();

            // SI EL LOGIN ES CORRECTO, TE MANDA A LA RUTA DASHBOARD
            return redirect()->route('dashboard');
        }

        // Si falla, te regresa al login con un error
        return back()->withErrors([
            'correo' => 'El correo o la contraseña son incorrectos.',
        ])->withInput($request->only('correo'));
    }

    // 2. PROCESAR REGISTRO (¡La función que nos faltaba!)
    public function registrar(Request $request)
    {
        // Validamos los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo',
            'password' => 'required|min:3|confirmed' // "confirmed" verifica que coincida con password_confirmation
        ]);

        // 1. Crear a la Persona primero
        $persona = Persona::create([
            'nombre' => $request->nombre,
            'apellido_p' => $request->apellido_p,
            'apellido_m' => '', // Lo dejamos en blanco por ahora
            'telefono' => null
        ]);

        // 2. Buscar el ID del rol "Cliente" (ID 1 según tu BD)
        $rolCliente = Rol::where('nombre_rol', 'Cliente')->first();

        // 3. Crear la Cuenta
        $cuenta = Cuenta::create([
            'correo' => $request->correo,
            'password' => Hash::make($request->password), // SIEMPRE ENCRIPTAR
            'username' => explode('@', $request->correo)[0] . rand(100,999), // Username automático
            'rol_id' => $rolCliente ? $rolCliente->id : 1,
            'persona_id' => $persona->id
        ]);

        // 4. Iniciar sesión automáticamente al registrarse
        Auth::login($cuenta);

        // 5. Redirigir a su panel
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
