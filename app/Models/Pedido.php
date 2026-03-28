<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    public $timestamps = false;
    protected $fillable = ['cuenta_id', 'direccion_id', 'repartidor_id', 'fecha', 'estado'];

    // Cliente que compró
    public function cliente() {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }

    // Repartidor asignado
    public function repartidor() {
        return $this->belongsTo(Cuenta::class, 'repartidor_id');
    }
}