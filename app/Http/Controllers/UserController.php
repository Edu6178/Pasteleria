<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuenta;
use App\Models\Persona;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserController extends Controller
{
    // --- 1. SOLICITUDES PENDIENTES ---
    public function pendientes()
    {
        $pendientes = Cuenta::with(['persona', 'rol'])->where('aprobado', 0)->get();
        $tipos = DB::table('tipos_trabajador')->get(); 
        
        // ¡AQUÍ ESTÁ LA MAGIA! Ahora busca correctamente "pendientes" en vez de "index"
        return view('admin.usuarios.pendientes', compact('pendientes', 'tipos'));
    }

    public function aprobar(Request $request, $id)
    {
        $request->validate(['tipo_trabajador_id' => 'required']);
        
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->aprobado = 1;
        $cuenta->tipo_trabajador_id = $request->tipo_trabajador_id;
        $cuenta->save();

        return back()->with('success', '¡Empleado aprobado y asignado a su puesto!');
    }

    public function rechazar($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete(); 
        return back()->with('success', 'Solicitud rechazada y eliminada.');
    }

    // --- 2. GESTIÓN DE CLIENTES ---
    public function clientes()
    {
        $clientes = Cuenta::with(['persona', 'rol'])
                          ->whereHas('rol', function ($query) {
                              $query->where('nombre_rol', 'LIKE', '%Cliente%');
                          })->get();
        return view('admin.usuarios.clientes', compact('clientes'));
    }

    // --- 3. GESTIÓN DE EMPLEADOS ---
    public function empleados()
    {
        $empleados = Cuenta::with(['persona', 'rol', 'tipoTrabajador'])
                            ->where('rol_id', 2)
                            ->where('aprobado', 1)
                            ->get();
        return view('admin.usuarios.empleados', compact('empleados'));
    }

    public function storeEmpleado(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido_p' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo',
            'username' => 'required|string|unique:cuentas,username',
            'password' => 'required|min:6'
        ]);

        try {
            DB::beginTransaction();

            $persona = Persona::create([
                'nombre' => $request->nombre,
                'apellido_p' => $request->apellido_p,
                'apellido_m' => $request->apellido_m,
                'telefono' => $request->telefono,
            ]);

            Cuenta::create([
                'correo' => $request->correo,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'rol_id' => 2,
                'persona_id' => $persona->id,
                'aprobado' => 1 
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Empleado contratado exitosamente.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }

    public function updateEmpleado(Request $request, $id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $persona = Persona::findOrFail($cuenta->persona_id);

        $request->validate([
            'nombre' => 'required|string|max:50',
            'correo' => 'required|email|unique:cuentas,correo,' . $id,
        ]);

        $persona->update($request->only(['nombre', 'apellido_p', 'apellido_m', 'telefono']));
        
        $cuentaData = $request->only(['correo', 'username']);
        if($request->filled('password')) {
            $cuentaData['password'] = Hash::make($request->password);
        }
        $cuenta->update($cuentaData);

        return redirect()->back()->with('success', 'Datos del empleado actualizados.');
    }

    public function destroy($id)
    {
        $cuenta = Cuenta::findOrFail($id);
        $cuenta->delete();
        return redirect()->back()->with('success', 'Usuario eliminado del sistema.');
    }

    // --- 4. EXCEL DEL EMPLEADO (PRODUCCIÓN) ---
    public function historialProduccion()
    {
        $mesActual = Carbon::now()->month;
        $anioActual = Carbon::now()->year;

        $registros = DB::table('registros_produccion')
            ->where('cuenta_id', auth()->id())
            ->whereMonth('fecha_atendido', $mesActual)
            ->whereYear('fecha_atendido', $anioActual)
            ->orderBy('fecha_atendido', 'desc')
            ->get();

        return view('empleado.historial.produccion', compact('registros'));
    }
}