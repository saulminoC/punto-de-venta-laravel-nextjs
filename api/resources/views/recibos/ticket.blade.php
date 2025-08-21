<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Venta</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; }
        .container { width: 300px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table th, .items-table td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
        .items-table th { font-weight: bold; }
        .text-right { text-align: right; }
        .totals { margin-top: 20px; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Mi Tienda POS</h1>
            <p>Recibo de Venta</p>
            <p>Fecha: {{ $venta->created_at->format('d/m/Y H:i:s') }}</p>
            <p>Venta ID: #{{ $venta->id }}</p>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th class="text-right">Precio</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venta->items as $item)
                <tr>
                    <td>{{ $item->producto->nombre }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td class="text-right">${{ number_format($item->precio_venta, 2) }}</td>
                    <td class="text-right">${{ number_format($item->precio_venta * $item->cantidad, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <p class="text-right"><strong>Total: ${{ number_format($venta->monto_total, 2) }}</strong></p>
        </div>

        <div class="footer">
            <p>¡Gracias por su compra!</p>
        </div>
    </div>
</body>
</html>