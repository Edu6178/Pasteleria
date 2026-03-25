<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    // LEER
    public function index()
    {
        // Traemos todas las categorías de la base de datos
        $categorias = Categoria::all();
        return view('admin.categorias.index', compact('categorias'));
    }

    // CREAR
    public function store(Request $request)
    {
        $request->validate([
            'tipo_categoria' => 'required|string|max:100'
        ]);

        Categoria::create($request->all());

        return back()->with('success', '¡Categoría agregada con éxito!');
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo_categoria' => 'required|string|max:100'
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());

        return back()->with('success', '¡La categoría fue actualizada correctamente!');
    }

    // ELIMINAR
    public function destroy($id)
    {
        Categoria::destroy($id);
        return back()->with('success', 'La categoría ha sido eliminada.');
    }
}
