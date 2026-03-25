<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Support\Facades\Storage; // ¡Súper importante para manejar archivos!

class ProductoController extends Controller
{
    // LEER
    public function index()
    {
        $productos = Producto::with('categoria')->get();
        $categorias = Categoria::all();
        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    // CREAR
    public function store(Request $request)
    {
        // 1. Validamos los datos
        $request->validate([
            'nombre_p' => 'required|string|max:100',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'nullable|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120' // <-- ¡Aumentado a 5MB (5120 KB)!
        ]);

        $datos = $request->all();

        // 2. ¡LA MAGIA DE LAS FOTOS ESTÁ AQUÍ!
        if ($request->hasFile('foto')) {
            // Esto toma el archivo ".tmp" de XAMPP, lo mueve a "storage/app/public/productos"
            // y guarda en la base de datos el nombre final (ej. "productos/foto_xyz.jpg")
            $datos['foto'] = $request->file('foto')->store('productos', 'public');
        }

        // 3. Guardamos en la base de datos
        Producto::create($datos);

        return back()->with('success', '¡Pastel agregado con su foto exitosamente!');
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        // 1. Validar también al actualizar para permitir los 5MB
        $request->validate([
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        $producto = Producto::findOrFail($id);
        $datos = $request->all();

        // Si suben una foto nueva al editar...
        if ($request->hasFile('foto')) {
            // Borramos la foto viejita del disco duro para no ocupar espacio basura
            if ($producto->foto) {
                Storage::disk('public')->delete($producto->foto);
            }
            // Guardamos la foto nueva
            $datos['foto'] = $request->file('foto')->store('productos', 'public');
        }

        $producto->update($datos);
        return back()->with('success', '¡El pastel fue actualizado correctamente!');
    }

    // ELIMINAR
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        // Si el pastel tenía foto, la borramos del disco duro al eliminarlo
        if ($producto->foto) {
            Storage::disk('public')->delete($producto->foto);
        }

        $producto->delete();
        return back()->with('success', 'El producto y su foto han sido eliminados.');
    }
}
