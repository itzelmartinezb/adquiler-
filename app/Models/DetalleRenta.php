<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleRenta extends Model
{
    protected $table = 'detalle_rentas';

    protected $fillable = [
        'renta_id',
        'articulo_id',
        'cantidad',
        'precio_unitario'
    ];

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }

    public function renta()
    {
        return $this->belongsTo(Renta::class);
    }
}