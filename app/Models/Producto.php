<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model {
    protected $table = 'productos';
    public $timestamps = false;
    // ¡Agregamos 'foto' aquí!
    protected $fillable = ['nombre_p', 'precio', 'stock', 'foto', 'categoria_id'];

    public function categoria() {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
