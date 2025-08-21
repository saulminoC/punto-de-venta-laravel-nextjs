<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    /**
     * Muestra una lista paginada de los productos para el panel de inventario.
     */
    public function index()
    {
        $productos = Product::with('categoria')->latest()->paginate(15);
        return response()->json($productos);
    }

    /**
     * Busca productos para la terminal de punto de venta (TPV).
     */
    public function search(Request $request)
    {
        $term = $request->input('term');
        
        // Búsqueda por código de barras exacto (para el escáner)
        if ($request->has('codigo_barras')) {
            $producto = Product::with('categoria')
                ->where('codigo_barras', $request->input('codigo_barras'))
                ->first();
            return response()->json($producto);
        }

        // Búsqueda general por término
        if ($term) {
            $productos = Product::with('categoria')
                ->where('nombre', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")
                ->take(10)
                ->get();
            return response()->json($productos);
        }

        return response()->json(collect());
    }

    /**
     * Guarda un nuevo producto.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:191',
            'sku' => 'required|string|max:191|unique:productos',
            'codigo_barras' => 'nullable|string|max:191|unique:productos,codigo_barras',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'cantidad_stock' => 'required|integer|min:0',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $producto = Product::create($validatedData);
        $producto->load('categoria');
        return response()->json($producto, 201);
    }

    /**
     * Muestra un producto específico.
     */
    public function show(Product $producto)
    {
        $producto->load('categoria');
        return response()->json($producto);
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Request $request, Product $producto)
    {
        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|string|max:191',
            'sku' => ['sometimes', 'required', 'string', 'max:191', Rule::unique('productos')->ignore($producto->id)],
            'codigo_barras' => ['nullable', 'string', 'max:191', Rule::unique('productos', 'codigo_barras')->ignore($producto->id)],
            'descripcion' => 'nullable|string',
            'precio' => 'sometimes|required|numeric|min:0',
            'cantidad_stock' => 'sometimes|required|integer|min:0',
            'categoria_id' => 'sometimes|required|exists:categorias,id',
        ]);

        $producto->update($validatedData);
        $producto->load('categoria');
        return response()->json($producto);
    }

    /**
     * Elimina un producto.
     */
    public function destroy(Product $producto)
    {
        $producto->delete();
        return response()->json(null, 204);
    }
}