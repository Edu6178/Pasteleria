<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;

class UserController extends Controller
{
    // Mostrar la lista de empleados pendientes
    public function pendientes()
    {
        // Buscamos todas las cuentas que sean 'Empleado' y no estén aprobadas (0)
        // Asumiendo que el rol_id 2 o 3 es empleado. Ajusta si es necesario o busca por nombre de rol si lo tienes así en BD.
        $pendientes = Cuenta::with(['persona', 'rol'])
            ->where('aprobado', 0)
            ->get();

        return view('admin.usuarios.index', compact('pendientes'));
    }

    // Acción para aprobar a un empleado
    public function aprobar($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->aprobado = 1; // Le damos luz verde
        $cuenta->save();

        return back()->with('success', '¡Empleado aprobado! Ya puede entrar al sistema.');
    }

    // Acción para rechazar (eliminar) a alguien que no es empleado real
    public function rechazar($id)
    {
        $cuenta = Cuenta::findOrFail($id);

        // Si tienes datos en la tabla personas que quieras borrar también:
        // if($cuenta->persona) { $cuenta->persona->delete(); }

        $cuenta->delete(); // Lo borramos de la base de datos

        return back()->with('success', 'Solicitud rechazada y eliminada.');
    }
}
