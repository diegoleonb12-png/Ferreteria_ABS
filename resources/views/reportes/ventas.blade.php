<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Reporte de ventas</title>
@include('reportes._estilos')
</head><body>
<h1>Reporte de ventas — Ferretería ABS Chipaque</h1>
<div class="sub">
    Periodo: {{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'inicio' }}
    a {{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'hoy' }}
    · Generado: {{ now()->format('d/m/Y H:i') }}
</div>

<table>
    <thead><tr><th>#</th><th>Fecha</th><th>Vendedor</th><th>Pago</th><th class="r">Total</th></tr></thead>
    <tbody>
    @forelse ($ventas as $v)
        <tr>
            <td>{{ $v->id_venta }}</td>
            <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
            <td>{{ $v->usuario->nombre_completo }}</td>
            <td>{{ $v->metodoPago->nombre }}</td>
            <td class="r">${{ number_format($v->total, 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="5">No hay ventas en el periodo.</td></tr>
    @endforelse
    </tbody>
    <tfoot><tr><td colspan="4" class="r b">Total general</td><td class="r b">${{ number_format($total, 0, ',', '.') }}</td></tr></tfoot>
</table>

<h2>Resumen por método de pago</h2>
<table>
    <thead><tr><th>Método</th><th class="r">Ventas</th><th class="r">Total</th></tr></thead>
    <tbody>
    @foreach ($porMetodo as $nombre => $d)
        <tr><td>{{ $nombre }}</td><td class="r">{{ $d['cantidad'] }}</td><td class="r">${{ number_format($d['total'], 0, ',', '.') }}</td></tr>
    @endforeach
    </tbody>
</table>
</body></html>
