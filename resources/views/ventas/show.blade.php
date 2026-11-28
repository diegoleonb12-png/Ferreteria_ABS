@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Venta #{{ $venta->id_venta }}</h3>
    <div>
        <a href="{{ route('reportes.factura', $venta) }}" target="_blank" class="btn btn-outline-danger">Factura PDF</a>
        <a href="{{ route('ventas.edit', $venta) }}" class="btn btn-outline-primary">Editar</a>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>
</div>
<div class="card card-body mb-3">
    <div><strong>Fecha:</strong> {{ $venta->fecha->format('d/m/Y H:i') }}</div>
    <div><strong>Vendedor:</strong> {{ $venta->usuario->nombre_completo }}</div>
    <div><strong>Método de pago:</strong> {{ $venta->metodoPago->nombre }}</div>
</div>
<table class="table bg-white">
    <thead><tr><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Precio unitario</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    @foreach ($venta->detalles as $d)
        <tr>
            <td>{{ $d->producto->nombre }}</td>
            <td class="text-end">{{ $d->cantidad }}</td>
            <td class="text-end">${{ number_format($d->precio_unitario, 0, ',', '.') }}</td>
            <td class="text-end">${{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">${{ number_format($venta->total, 0, ',', '.') }}</th></tr></tfoot>
</table>
@endsection
