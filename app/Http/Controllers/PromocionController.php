<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promocion;
use App\Models\Producto;

class PromocionController extends Controller
{
    public function index()
    {
        $promociones = Promocion::with('productos')->get();
        $productos = Producto::all();

        return view('admin.promociones.index', compact('promociones', 'productos'));
    }

    public function store(Request $request)
    {
        // Validamos usando nombre_promo y SIN descripcion
        $request->validate([
            'nombre_promo' => 'required|string|max:150',
            'descuento' => 'required|numeric|min:1|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|boolean',
            'productos' => 'nullable|array'
        ]);

        $promo = Promocion::create($request->except('productos'));

        if ($request->has('productos')) {
            $promo->productos()->sync($request->productos);
        }

        return back()->with('success', '¡Promoción creada y vinculada a los pasteles!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_promo' => 'required|string|max:150',
            'descuento' => 'required|numeric|min:1|max:100',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|boolean',
            'productos' => 'nullable|array'
        ]);

        $promo = Promocion::findOrFail($id);
        $promo->update($request->except('productos'));

        if ($request->has('productos')) {
            $promo->productos()->sync($request->productos);
        } else {
            $promo->productos()->detach();
        }

        return back()->with('success', '¡La promoción fue actualizada correctamente!');
    }

    public function destroy($id)
    {
        Promocion::destroy($id);
        return back()->with('success', 'La promoción ha sido eliminada.');
    }
}
