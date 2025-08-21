<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function ventasDelPeriodo(Request $request)
    {
        $hoy = Carbon::today();
        $inicioSemana = Carbon::now()->startOfWeek();
        $inicioMes = Carbon::now()->startOfMonth();

        $ventasHoy = Sale::whereDate('created_at', $hoy)->sum('monto_total');
        $ventasSemana = Sale::where('created_at', '>=', $inicioSemana)->sum('monto_total');
        $ventasMes = Sale::where('created_at', '>=', $inicioMes)->sum('monto_total');
        
        return response()->json([
            'hoy' => $ventasHoy,
            'semana' => $ventasSemana,
            'mes' => $ventasMes,
        ]);
    }

    public function ventasUltimos7Dias()
    {
        $ventas = Sale::select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('SUM(monto_total) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('fecha')
            ->orderBy('fecha', 'asc')
            ->get();

        return response()->json($ventas);
    }

    public function productosMasVendidos()
    {
        $productos = SaleItem::select(
                'productos.nombre',
                DB::raw('SUM(venta_detalles.cantidad) as total_vendido')
            )
            ->join('productos', 'venta_detalles.producto_id', '=', 'productos.id')
            ->groupBy('productos.nombre')
            ->orderBy('total_vendido', 'desc')
            ->take(10)
            ->get();
            
        return response()->json($productos);
    }

    public function productosBajoStock()
    {
        // Consideramos "bajo stock" 5 o menos unidades.
        $productos = Product::where('cantidad_stock', '<=', 5)
            ->orderBy('cantidad_stock', 'asc')
            ->get();

        return response()->json($productos);
    }
}