@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ventas</h3>
    <a href="{{ route('ventas.create') }}" class="btn btn-primary">Nueva venta</a>
</div>

<form method="GET" target="_blank" class="row g-2 align-items-end mb-3">
    <div class="col-md-3"><label class="form-label small mb-0">Desde</label><input type="date" name="desde" class="form-control"></div>
    <div class="col-md-3"><label class="form-label small mb-0">Hasta</label><input type="date" name="hasta" class="form-control"></div>
    <div class="col-md-3"><button class="btn btn-outline-danger w-100" formaction="{{ route('reportes.ventas') }}">Reporte PDF</button></div>
    <div class="col-md-3"><button class="btn btn-outline-success w-100" formaction="{{ route('reportes.ventas.excel') }}">Reporte Excel</button></div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Fecha</th><th>Vendedor</th><th>Pago</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse ($ventas as $v)
        <tr>
            <td>{{ $v->id_venta }}</td>
            <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
            <td>{{ $v->usuario->nombre_completo }}</td>
            <td>{{ $v->metodoPago->nombre }}</td>
            <td class="text-end">${{ number_format($v->total, 0, ',', '.') }}</td>
            <td class="text-end">
                <a href="{{ route('ventas.show', $v) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                <a href="{{ route('ventas.edit', $v) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                <form method="POST" action="{{ route('ventas.destroy', $v) }}" class="d-inline" onsubmit="return confirm('¿Eliminar la venta? El stock volverá al inventario.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Aún no hay ventas.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $ventas->links('pagination::bootstrap-5') }}
@endsection
