<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model {
    protected $table = 'roles';
    public $timestamps = false; // Tu BD no tiene created_at
    protected $fillable = ['nombre_rol'];
}
