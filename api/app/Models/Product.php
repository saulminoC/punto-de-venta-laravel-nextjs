<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Le decimos a Eloquent que la tabla se llama 'productos'
    protected $table = 'productos';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'sku',
        'codigo_barras',
        'descripcion',
        'precio',
        'cantidad_stock',
        'categoria_id',
    ];

    /**
     * Define la relación inversa "pertenece a" con Categoria.
     * Un Producto pertenece a una Categoría.
     */
    public function categoria()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }
}