<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    // Conectamos con la tabla
    protected $table = 'promociones';

    // Desactivamos timestamps si no los tienes en tu BD
    public $timestamps = false;

    // Solo los campos que REALMENTE existen en tu base de datos
    protected $fillable = [
        'nombre_promo',
        'descuento',
        'fecha_inicio',
        'fecha_fin',
        'estado'
    ];

    // Relación de muchos a muchos con Productos
    public function productos() {
        return $this->belongsToMany(Producto::class, 'producto_promocion', 'promocion_id', 'producto_id');
    }
}
