<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleRenta extends Model
{
    use HasFactory;

    protected $fillable = [
        'renta_id',
        'articulo_id',
        'cantidad',
        'precio_unitario'
    ];

    public function renta()
    {
        return $this->belongsTo(Renta::class);
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class);
    }
}