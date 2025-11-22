<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $fillable = [
        'usuario_id',
        'monto_inicial',
        'monto_final',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function pedidos()
{
    return $this->hasMany(Pedido::class);
}
}

