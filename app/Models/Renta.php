<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\DetalleRenta;

class Renta extends Model
{
    use HasFactory;

    protected $table = 'rentas';

protected $fillable = [
    'cliente',
    'correo',
    'telefono',
    'direccion',
    'fecha_renta',
    'fecha_entrega',
    'total'
];
    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con detalles de renta
    public function detalles()
    {
        return $this->hasMany(DetalleRenta::class);
    }
}