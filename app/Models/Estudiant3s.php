<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiant3s extends Model
{
    /** @use HasFactory<\Database\Factories\Estudiant3sFactory> */
    use HasFactory;

    protected $fillable = [
        'Nombre_Completo',
        'Correo_electronico',
        'Telefono',
        'Direccion',
        'Num_cuenta_institucional',
        'Ingreso',
        'Lugar_Origen',
    ];
}
