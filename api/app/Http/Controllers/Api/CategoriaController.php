<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category; // Importamos el modelo de Categoría
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Muestra una lista de todas las categorías.
     */
    public function index()
    {
        // Buscamos todas las categorías y las ordenamos por nombre
        $categorias = Category::orderBy('nombre')->get();
        return response()->json($categorias);
    }
}