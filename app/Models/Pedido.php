<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'mesa_id',
        'usuario_id',
        'estado',
        'total',
        'fecha_hora', 
        'caja_id',
         'numero',
    ];

    public function cliente()
{
    return $this->belongsTo(Cliente::class);
}

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
    public function getTotalAttribute()
{
    return $this->detalles->sum(function ($detalle) {
        return $detalle->total ?? ($detalle->precio * $detalle->cantidad);
    });
}
public function comprobante()
{
    return $this->hasOne(Comprobante::class);
}

public function caja()
{
    return $this->belongsTo(Caja::class);
}



}

