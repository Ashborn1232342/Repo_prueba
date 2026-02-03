<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facultad;

class Reportes extends Model
{
    /** @use HasFactory<\Database\Factories\ReportesFactory> */
    use HasFactory;

    protected $fillable = [
        'Cam',
        'Cmat',
        'Pma',
    ];


}
