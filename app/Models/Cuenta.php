<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Cuenta extends Authenticatable {
    protected $table = 'cuentas';
    public $timestamps = false;

    // Agregamos 'tipo_trabajador_id' a la lista para que se pueda guardar
    protected $fillable = ['correo', 'password', 'username', 'rol_id', 'persona_id', 'aprobado', 'tipo_trabajador_id'];
    protected $hidden = ['password'];

    public function rol() {
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }

    public function persona() {
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }

    // La relación para saber su puesto
    public function tipoTrabajador() {
        return $this->belongsTo(TipoTrabajador::class, 'tipo_trabajador_id', 'id');
    }
}