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

        // LIMPIEZA: Nos aseguramos de leer el rol exacto de tu BD
        $nombreRol = trim(strtolower($cuenta->rol->nombre_rol));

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
