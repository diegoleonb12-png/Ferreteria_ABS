<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Factura #{{ $venta->id_venta }}</title>
@include('reportes._estilos')
</head><body>
<h1>Ferretería ABS Chipaque — Factura #{{ $venta->id_venta }}</h1>
<div class="sub">
    Fecha: {{ $venta->fecha->format('d/m/Y H:i') }} · Vendedor: {{ $venta->usuario->nombre_completo }}
    · Pago: {{ $venta->metodoPago->nombre }}
</div>
<table>
    <thead><tr><th>Producto</th><th class="r">Cant.</th><th class="r">Precio unit.</th><th class="r">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($venta->detalles as $d)
        <tr>
            <td>{{ $d->producto->nombre }}</td>
            <td class="r">{{ $d->cantidad }}</td>
            <td class="r">${{ number_format($d->precio_unitario, 0, ',', '.') }}</td>
            <td class="r">${{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><td colspan="3" class="r b">TOTAL</td><td class="r b">${{ number_format($venta->total, 0, ',', '.') }}</td></tr></tfoot>
</table>
<p>¡Gracias por su compra!</p>
</body></html>
