<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Cuenta extends Authenticatable {
    protected $table = 'cuentas';
    public $timestamps = false;

    protected $fillable = ['correo', 'password', 'username', 'rol_id', 'persona_id'];
    protected $hidden = ['password'];

    public function rol() {
        return $this->belongsTo(Rol::class, 'rol_id', 'id');
    }

    public function persona() {
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
}
