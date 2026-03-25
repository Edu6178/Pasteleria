<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;

class UserController extends Controller
{
    // 1. Mostrar la lista de empleados pendientes
    public function pendientes()
    {
        $pendientes = Cuenta::with(['persona', 'rol'])
            ->where('aprobado', 0)
            ->get();

        return view('admin.usuarios.pendientes', compact('pendientes'));
    }

    // 2. Acción para aprobar a un empleado
    public function aprobar($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->aprobado = 1;
        $cuenta->save();

        return back()->with('success', '¡Empleado aprobado! Ya puede entrar al sistema.');
    }

    // 3. Acción para rechazar a un empleado pendiente
    public function rechazar($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete();

        return back()->with('success', 'Solicitud rechazada y eliminada.');
    }

    // ---------------- NUEVAS FUNCIONES ----------------

    // 4. Mostrar lista de Clientes
    public function clientes()
    {
        // Buscamos las cuentas cuyo rol contenga la palabra "Cliente"
        $clientes = Cuenta::with(['persona', 'rol'])
            ->whereHas('rol', function ($query) {
                $query->where('nombre_rol', 'LIKE', '%Cliente%');
            })->get();

        return view('admin.usuarios.clientes', compact('clientes'));
    }

    // 5. Mostrar lista de Empleados (Ya aprobados)
    public function empleados()
    {
        // Buscamos cuentas de "Empleado" que sí estén aprobadas (1)
        $empleados = Cuenta::with(['persona', 'rol'])
            ->where('aprobado', 1)
            ->whereHas('rol', function ($query) {
                $query->where('nombre_rol', 'LIKE', '%Empleado%');
            })->get();

        return view('admin.usuarios.empleados', compact('empleados'));
    }

    // 6. Eliminar cualquier usuario (Cliente o Empleado)
    public function destroy($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete();

        return back()->with('success', 'El usuario ha sido eliminado del sistema.');
    }
}
