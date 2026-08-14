<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $primaryKey = 'producto_id';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'precio',
        'existencia',
        'categoria',
        'imagen1',
        'imagen2',
        'imagen3',
    ];

    public function ventas()
    {
        return $this->belongsToMany(Venta::class, 'detalle_venta', 'producto_id', 'venta_id')
            ->withPivot('cantidad');
    }
}
