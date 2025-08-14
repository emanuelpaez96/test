<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $filliable = [
        'nomb_materia',
        'descripcion',
        'carrera_id',
    ];
}
