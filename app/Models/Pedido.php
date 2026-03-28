<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    public $timestamps = false;
    
    // AQUÍ ESTÁ LA MAGIA: Agregamos metodo_pago y total_pago
    protected $fillable = [
        'cuenta_id', 
        'direccion_id', 
        'repartidor_id', 
        'fecha', 
        'estado', 
        'metodo_pago', 
        'total_pago'
    ];

    // Cliente que compró
    public function cliente() {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }

    // Repartidor asignado
    public function repartidor() {
        return $this->belongsTo(Cuenta::class, 'repartidor_id');
    }
}