<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Estudiante;
class Facultad extends Model
{
    /** @use HasFactory<\Database\Factories\FacultadFactory> */
    use HasFactory;

    protected $fillable = [
        'Nombre_Facultad',
    ];



}
