<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    // Nombre de la tabla que creamos con SQL
    protected $table = 'carrito';

    // Desactivamos timestamps si no los agregaste en el SQL
    public $timestamps = false;

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'cuenta_id',
        'producto_id',
        'cantidad'
    ];

    /**
     * Relación con el Producto para poder mostrar nombre, precio y foto en el carrito.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    /**
     * Relación con la Cuenta (el cliente dueño del carrito).
     */
    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }
}