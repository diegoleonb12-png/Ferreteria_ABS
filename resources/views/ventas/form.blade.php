@extends('layouts.app')
@section('content')
@php
    $lineasIniciales = old('items') ? array_values(old('items')) : $lineas;
@endphp
<h3>{{ $venta->exists ? 'Editar venta #' . $venta->id_venta : 'Nueva venta' }}</h3>

<form method="POST" id="form-venta" class="card card-body mt-3"
      action="{{ $venta->exists ? route('ventas.update', $venta) : route('ventas.store') }}">
    @csrf
    @if ($venta->exists) @method('PUT') @endif

    <div class="mb-3 col-md-4 px-0">
        <label class="form-label">Método de pago</label>
        <select name="id_metodo_pago" class="form-select" required>
            <option value="">Seleccione…</option>
            @foreach ($metodos as $m)
                <option value="{{ $m->id_metodo_pago }}" @selected(old('id_metodo_pago', $venta->id_metodo_pago) == $m->id_metodo_pago)>{{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>

    <table class="table align-middle" id="tabla-items">
        <thead><tr><th>Producto</th><th style="width:120px">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th><th></th></tr></thead>
        <tbody></tbody>
        <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end" id="total">$0</th><th></th></tr></tfoot>
    </table>

    <div class="mb-3"><button type="button" class="btn btn-outline-primary" id="agregar">+ Agregar producto</button></div>

    <div>
        <button class="btn btn-primary">{{ $venta->exists ? 'Guardar cambios' : 'Registrar venta' }}</button>
        <a href="{{ route('ventas.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>

<template id="fila">
    <tr>
        <td>
            <select class="form-select producto" required>
                <option value="">Seleccione…</option>
                @foreach ($productos as $p)
                    @php $disp = $p->stock + ($disponible[$p->id_producto] ?? 0); @endphp
                    <option value="{{ $p->id_producto }}" data-precio="{{ $p->precio }}" data-stock="{{ $disp }}">
                        {{ $p->nombre }} ({{ $p->presentacion->nombre ?? '' }}) · stock: {{ $disp }}
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" min="1" value="1" class="form-control cantidad" required></td>
        <td class="text-end precio">$0</td>
        <td class="text-end subtotal">$0</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger quitar">✕</button></td>
    </tr>
</template>

<script>
const lineas = @json($lineasIniciales);
const tbody = document.querySelector('#tabla-items tbody');
const fmt = n => '$' + Math.round(n).toLocaleString('es-CO');
let idx = 0;

function recalcular() {
    let total = 0;
    tbody.querySelectorAll('tr').forEach(tr => {
        const opt = tr.querySelector('.producto').selectedOptions[0];
        const precio = parseFloat(opt?.dataset.precio || 0);
        const stock = parseInt(opt?.dataset.stock || 0);
        const cant = tr.querySelector('.cantidad');
        if (stock) cant.max = stock;
        const sub = precio * (parseInt(cant.value) || 0);
        tr.querySelector('.precio').textContent = fmt(precio);
        tr.querySelector('.subtotal').textContent = fmt(sub);
        total += sub;
    });
    document.getElementById('total').textContent = fmt(total);
}

function agregarFila(l) {
    const tr = document.getElementById('fila').content.firstElementChild.cloneNode(true);
    const sel = tr.querySelector('.producto');
    const cant = tr.querySelector('.cantidad');
    sel.name = `items[${idx}][id_producto]`;
    cant.name = `items[${idx}][cantidad]`;
    idx++;
    if (l) { sel.value = l.id_producto; cant.value = l.cantidad; }
    tbody.appendChild(tr);
    recalcular();
}

document.getElementById('agregar').addEventListener('click', () => agregarFila());
tbody.addEventListener('input', recalcular);
tbody.addEventListener('click', e => {
    if (e.target.classList.contains('quitar')) { e.target.closest('tr').remove(); recalcular(); }
});
document.getElementById('form-venta').addEventListener('submit', e => {
    if (!tbody.children.length) { e.preventDefault(); alert('Agrega al menos un producto.'); }
});

if (lineas.length) lineas.forEach(agregarFila); else agregarFila();
</script>
@endsection
