<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoTrabajador extends Model
{
    // Le decimos exactamente cómo se llama la tabla en la base de datos
    protected $table = 'tipos_trabajador';
    
    // Apagamos los timestamps porque tu tabla no tiene created_at ni updated_at
    public $timestamps = false;

    // Los campos que se pueden llenar
    protected $fillable = ['nombre_tipo'];

    // Relación inversa: Un tipo de trabajador puede tener muchas cuentas (empleados)
    public function cuentas() {
        return $this->hasMany(Cuenta::class, 'tipo_trabajador_id', 'id');
    }
}