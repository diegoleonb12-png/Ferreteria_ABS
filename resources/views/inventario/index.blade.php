@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Inventario</h3>
    <div>
        <a href="{{ route('reportes.inventario') }}" target="_blank" class="btn btn-outline-danger">Reporte PDF</a>
        @if (request('bajo'))
            <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary">Ver todo</a>
        @else
            <a href="{{ route('inventario.index', ['bajo' => 1]) }}" class="btn btn-warning">Solo bajo stock</a>
        @endif
    </div>
</div>

<form method="POST" action="{{ route('inventario.movimientos.store') }}" class="card card-body mb-4">
    @csrf
    <h6>Registrar movimiento</h6>
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small mb-0">Producto</label>
            <select name="id_producto" class="form-select" required>
                <option value="">Seleccione…</option>
                @foreach ($todos as $p)
                    <option value="{{ $p->id_producto }}" @selected(old('id_producto') == $p->id_producto)>{{ $p->nombre }} (stock: {{ $p->stock }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Tipo</label>
            <select name="tipo_mov" class="form-select" required>
                <option value="ENTRADA" @selected(old('tipo_mov') == 'ENTRADA')>ENTRADA (llega mercancía)</option>
                <option value="SALIDA" @selected(old('tipo_mov') == 'SALIDA')>SALIDA</option>
                <option value="AJUSTE" @selected(old('tipo_mov') == 'AJUSTE')>AJUSTE (+/−)</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="{{ old('cantidad') }}" required>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Registrar</button></div>
    </div>
    <div class="form-text">En AJUSTE usa un número negativo para restar (ej. −3 por pérdida o daño).</div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="text-end">Stock</th><th>Estado</th></tr></thead>
    <tbody>
    @forelse ($productos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->categoria->nombre }}</td>
            <td>{{ $p->marca->nombre }}</td>
            <td>{{ $p->presentacion->nombre }}</td>
            <td class="text-end">{{ $p->stock }}</td>
            <td>
                @if ($p->bajo_stock) <span class="badge bg-warning text-dark">Bajo stock</span>
                @else <span class="badge bg-success">OK</span> @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Sin registros.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $productos->links('pagination::bootstrap-5') }}

<h5 class="mt-4">Últimos movimientos</h5>
<table class="table table-sm bg-white">
    <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th class="text-end">Cantidad</th></tr></thead>
    <tbody>
    @foreach ($movimientos as $m)
        <tr>
            <td>{{ $m->fecha->format('d/m/Y H:i') }}</td>
            <td>{{ $m->producto->nombre }}</td>
            <td>
                <span class="badge {{ $m->tipo_mov === 'ENTRADA' ? 'bg-success' : ($m->tipo_mov === 'SALIDA' ? 'bg-danger' : 'bg-secondary') }}">{{ $m->tipo_mov }}</span>
            </td>
            <td class="text-end">{{ $m->cantidad }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
