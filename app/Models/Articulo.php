<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    use HasFactory;

    protected $table = 'articulos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'estado',
        'tipo_id'
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetalleRenta::class);
    }
}
