<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Correo extends Model
{
    protected $table = 'correos';

    protected $primaryKey = 'correo_id';

    public $timestamps = false;

    protected $fillable = [
        'correo',
        'empleado_id'
    ];
}