<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        // Cargamos los productos con su categoría y filtramos solo las promos vigentes y activas
        $productos = Producto::with(['categoria', 'promociones' => function($query) {
            $query->where('estado', 1)
                ->whereDate('fecha_inicio', '<=', now())
                ->whereDate('fecha_fin', '>=', now());
        }])->get();

        $categorias = Categoria::all();
        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_p' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'categoria_id' => 'nullable|exists:categorias,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $ruta = $request->file('foto')->store('productos', 'public');
            $data['foto'] = $ruta;
        }

        Producto::create($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'nombre_p' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'categoria_id' => 'nullable|exists:categorias,id'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($producto->foto) {
                Storage::disk('public')->delete($producto->foto);
            }
            $ruta = $request->file('foto')->store('productos', 'public');
            $data['foto'] = $ruta;
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        if ($producto->foto) {
            Storage::disk('public')->delete($producto->foto);
        }
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado.');
    }
}
