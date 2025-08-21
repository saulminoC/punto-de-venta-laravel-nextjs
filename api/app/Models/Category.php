<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Le decimos a Eloquent que la tabla se llama 'categorias'
    protected $table = 'categorias';

    // Campos que se pueden llenar masivamente
    protected $fillable = ['nombre', 'descripcion'];

    /**
     * Define la relación "uno a muchos" con Producto.
     * Una Categoría tiene muchos Productos.
     */
    public function productos()
    {
        return $this->hasMany(Product::class, 'categoria_id');
    }
}