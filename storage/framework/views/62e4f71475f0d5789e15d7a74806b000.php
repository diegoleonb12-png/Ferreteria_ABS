<?php $__env->startSection('content'); ?>
<?php
    $lineasIniciales = old('items') ? array_values(old('items')) : $lineas;
?>
<h3><?php echo e($venta->exists ? 'Editar venta #' . $venta->id_venta : 'Nueva venta'); ?></h3>

<form method="POST" id="form-venta" class="card card-body mt-3"
      action="<?php echo e($venta->exists ? route('ventas.update', $venta) : route('ventas.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($venta->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3 col-md-4 px-0">
        <label class="form-label">Método de pago</label>
        <select name="id_metodo_pago" class="form-select" required>
            <option value="">Seleccione…</option>
            <?php $__currentLoopData = $metodos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m->id_metodo_pago); ?>" <?php if(old('id_metodo_pago', $venta->id_metodo_pago) == $m->id_metodo_pago): echo 'selected'; endif; ?>><?php echo e($m->nombre); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <table class="table align-middle" id="tabla-items">
        <thead><tr><th>Producto</th><th style="width:120px">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th><th></th></tr></thead>
        <tbody></tbody>
        <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end" id="total">$0</th><th></th></tr></tfoot>
    </table>

    <div class="mb-3"><button type="button" class="btn btn-outline-primary" id="agregar">+ Agregar producto</button></div>

    <div>
        <button class="btn btn-primary"><?php echo e($venta->exists ? 'Guardar cambios' : 'Registrar venta'); ?></button>
        <a href="<?php echo e(route('ventas.index')); ?>" class="btn btn-link">Cancelar</a>
    </div>
</form>

<template id="fila">
    <tr>
        <td>
            <select class="form-select producto" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $disp = $p->stock + ($disponible[$p->id_producto] ?? 0); ?>
                    <option value="<?php echo e($p->id_producto); ?>" data-precio="<?php echo e($p->precio); ?>" data-stock="<?php echo e($disp); ?>">
                        <?php echo e($p->nombre); ?> (<?php echo e($p->presentacion->nombre ?? ''); ?>) · stock: <?php echo e($disp); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </td>
        <td><input type="number" min="1" value="1" class="form-control cantidad" required></td>
        <td class="text-end precio">$0</td>
        <td class="text-end subtotal">$0</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger quitar">✕</button></td>
    </tr>
</template>

<script>
const lineas = <?php echo json_encode($lineasIniciales, 15, 512) ?>;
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\ventas\form.blade.php ENDPATH**/ ?>