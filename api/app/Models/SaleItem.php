<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $table = 'venta_detalles';

    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio_venta',
    ];

    /**
     * Define la relación "pertenece a" con Producto.
     * Un detalle de venta pertenece a un producto.
     */
    public function producto()
    {
        return $this->belongsTo(Product::class, 'producto_id');
    }
}