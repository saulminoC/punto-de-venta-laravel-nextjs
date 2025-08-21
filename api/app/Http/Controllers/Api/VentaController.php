<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Validation\ValidationException;
use PDF;

class VentaController extends Controller
{
    public function index()
    {
        // ANTES: Sale::with(['usuario:id,nombre', 'items:id,venta_id,producto_id,cantidad,precio_venta'])
        // AHORA, cargamos el producto dentro de cada item:
        $ventas = Sale::with(['usuario:id,nombre', 'items.producto:id,nombre'])
            ->latest()
            ->paginate(15);

        return response()->json($ventas);
    }
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);

        try {
            // Iniciamos una transacción. Si algo falla, todo se revierte.
            $venta = DB::transaction(function () use ($request) {
                $totalVenta = 0;
                $itemsParaVenta = [];

                foreach ($request->items as $itemData) {
                    $producto = Product::findOrFail($itemData['producto_id']);

                    // 1. Verificar el stock
                    if ($producto->cantidad_stock < $itemData['cantidad']) {
                        // Si no hay stock, lanzamos una excepción para revertir la transacción.
                        throw ValidationException::withMessages([
                            'stock' => 'No hay suficiente stock para el producto: ' . $producto->nombre,
                        ]);
                    }

                    // 2. Calcular el total y preparar los items
                    $totalVenta += $producto->precio * $itemData['cantidad'];
                    $itemsParaVenta[] = [
                        'producto_id' => $producto->id,
                        'cantidad' => $itemData['cantidad'],
                        'precio_venta' => $producto->precio,
                    ];

                    // 3. Descontar el stock
                    $producto->cantidad_stock -= $itemData['cantidad'];
                    $producto->save();
                }

                // 4. Crear el registro de la venta
                $venta = Sale::create([
                    'usuario_id' => $request->user()->id,
                    'monto_total' => $totalVenta,
                ]);

                // 5. Crear los detalles de la venta
                foreach ($itemsParaVenta as $itemVenta) {
                    $venta->items()->create($itemVenta);
                }

                return $venta;
            });

            return response()->json($venta->load('items.producto'), 201);

        } catch (ValidationException $e) {
            // Capturamos el error de stock y lo devolvemos como un 422
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            // Cualquier otro error, devolvemos un 500
            return response()->json(['message' => 'Ocurrió un error al procesar la venta.'], 500);
        }
    }

    public function generarRecibo(Sale $venta)
    {
        // Cargamos las relaciones necesarias
        $venta->load('items.producto');

        // Generamos el PDF
        $pdf = PDF::loadView('recibos.ticket', compact('venta'));

        // Devolvemos el PDF para que se muestre o descargue en el navegador
        return $pdf->stream('recibo_venta_' . $venta->id . '.pdf');
    }
}