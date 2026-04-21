<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model {
    protected $table = 'personas';

    // Apagamos los timestamps si tu tabla no los tiene
    public $timestamps = false;

    // Agregamos 'edad' a la lista de campos permitidos
    protected $fillable = ['nombre', 'apellido_p', 'apellido_m', 'telefono', 'edad'];
}
