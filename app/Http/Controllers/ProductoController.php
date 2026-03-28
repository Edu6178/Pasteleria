<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    // --- VISTA ADMIN ---
    public function index()
    {
        $productos = Producto::with(['categoria', 'promociones'])->get();
        $categorias = Categoria::all();
        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_p' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'nullable|exists:categorias,id',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('productos', 'public');
        }

        Producto::create($data);
        return back()->with('success', 'Pastel agregado al catálogo.');
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'nombre_p' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($producto->foto) {
                Storage::disk('public')->delete($producto->foto);
            }
            $data['foto'] = $request->file('foto')->store('productos', 'public');
        }

        $producto->update($data);
        return back()->with('success', 'Producto actualizado.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        if ($producto->foto) {
            Storage::disk('public')->delete($producto->foto);
        }
        $producto->delete();
        return back()->with('success', 'Producto eliminado.');
    }

    // --- VISTA EMPLEADO (Solo Lectura) ---
    public function inventarioEmpleado()
    {
        $productos = Producto::with('categoria')->get();
        $categorias = Categoria::all();
        
        // Ajustado a tu estructura de carpetas: empleado/inventario/inventario.blade.php
        return view('empleado.inventario.inventario', compact('productos', 'categorias'));
    }
}