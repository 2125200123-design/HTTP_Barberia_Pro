<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $table = 'empleados';

    protected $primaryKey = 'empleado_id';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'apellido_p',
        'apellido_m',
        'telefono',
        'rfc',
        'domicilio',
        'contrasena',
        'rol',
        'imagen_emp'
    ];


    public function correo()
    {
        return $this->hasOne(Correo::class, 'empleado_id');
    }
}