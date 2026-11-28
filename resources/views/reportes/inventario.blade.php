<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Reporte de inventario</title>
@include('reportes._estilos')
</head><body>
<h1>Reporte de inventario — Ferretería ABS Chipaque</h1>
<div class="sub">Generado: {{ now()->format('d/m/Y H:i') }} · Se marca "REABASTECER" con stock ≤ {{ \App\Models\Producto::STOCK_MINIMO }}. Los productos con menos stock aparecen primero.</div>
<table>
    <thead><tr><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="r">Stock</th><th class="r">Valor</th><th>Estado</th></tr></thead>
    <tbody>
    @foreach ($productos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->categoria->nombre }}</td>
            <td>{{ $p->marca->nombre }}</td>
            <td>{{ $p->presentacion->nombre }}</td>
            <td class="r">{{ $p->stock }}</td>
            <td class="r">${{ number_format($p->stock * $p->precio, 0, ',', '.') }}</td>
            <td class="{{ $p->bajo_stock ? 'low' : '' }}">{{ $p->bajo_stock ? 'REABASTECER' : 'OK' }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><td colspan="5" class="r b">Valor total del inventario</td><td class="r b">${{ number_format($valorTotal, 0, ',', '.') }}</td><td></td></tr></tfoot>
</table>
</body></html>
