<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $cuenta = Auth::user();

        if (!$cuenta) {
            return redirect()->route('login');
        }

        $nombreRol = trim(strtolower($cuenta->rol->nombre_rol));

        // EL CADENERO DE SEGURIDAD
        if ($nombreRol === 'empleado' && $cuenta->aprobado == 0) {
            return redirect()->route('pendiente.aprobacion');
        }

        // REDIRECCIÓN EXACTA
        if ($nombreRol === 'admin' || $nombreRol === 'administrador') {
            return view('admin.dashboard');

        } elseif ($nombreRol === 'empleado') {
            return view('empleado.dashboard');

        } else {
            return view('cliente.dashboard');
        }
    }
}
