<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorito extends Model
{
    // Le indicamos explícitamente el nombre de la tabla que acabas de crear
    protected $table = 'favoritos';

    // Los campos que podemos llenar al darle al corazón
    protected $fillable = [
        'cuenta_id', 
        'producto_id'
    ];

    // Relación: Un favorito trae toda la información del pastel
    public function producto() {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
    
    // Relación: Un favorito pertenece a un cliente específico
    public function cuenta() {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }
}