<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
    protected $table = 'clientes'; 

    protected $fillable = [
        'nombres',
        'primer_apellido',
        'segundo_apellido',
        'ci_nit',
        'direccion',
        'telefono',
    ];

    public function pedidos()
{
    return $this->hasMany(Pedido::class);
}
}
