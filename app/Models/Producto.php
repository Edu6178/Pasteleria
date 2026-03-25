<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Conectamos con la tabla
    protected $table = 'productos';

    // ¡AQUÍ ESTÁ LA MAGIA! Apagamos las fechas automáticas para evitar el error
    public $timestamps = false;

    // Campos permitidos
    protected $fillable = [
        'nombre_p',
        'descripcion',
        'precio',
        'stock',
        'foto',
        'categoria_id'
    ];

    // Relación con Categorías
    public function categoria() {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación con Promociones
    public function promociones() {
        return $this->belongsToMany(Promocion::class, 'producto_promocion', 'producto_id', 'promocion_id');
    }
}
