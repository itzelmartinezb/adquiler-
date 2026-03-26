<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    // Nombre real de tu tabla en MySQL
    protected $table = 'rol';

    // Clave primaria real de tu tabla
    protected $primaryKey = 'id_rol';

    // Campos que se pueden guardar
    protected $fillable = [
        'nombre'
    ];
}
