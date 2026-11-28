<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Inventario</h3>
    <div>
        <a href="<?php echo e(route('reportes.inventario')); ?>" target="_blank" class="btn btn-outline-danger">Reporte PDF</a>
        <?php if(request('bajo')): ?>
            <a href="<?php echo e(route('inventario.index')); ?>" class="btn btn-outline-secondary">Ver todo</a>
        <?php else: ?>
            <a href="<?php echo e(route('inventario.index', ['bajo' => 1])); ?>" class="btn btn-warning">Solo bajo stock</a>
        <?php endif; ?>
    </div>
</div>

<form method="POST" action="<?php echo e(route('inventario.movimientos.store')); ?>" class="card card-body mb-4">
    <?php echo csrf_field(); ?>
    <h6>Registrar movimiento</h6>
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small mb-0">Producto</label>
            <select name="id_producto" class="form-select" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $todos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id_producto); ?>" <?php if(old('id_producto') == $p->id_producto): echo 'selected'; endif; ?>><?php echo e($p->nombre); ?> (stock: <?php echo e($p->stock); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-0">Tipo</label>
            <select name="tipo_mov" class="form-select" required>
                <option value="ENTRADA" <?php if(old('tipo_mov') == 'ENTRADA'): echo 'selected'; endif; ?>>ENTRADA (llega mercancía)</option>
                <option value="SALIDA" <?php if(old('tipo_mov') == 'SALIDA'): echo 'selected'; endif; ?>>SALIDA</option>
                <option value="AJUSTE" <?php if(old('tipo_mov') == 'AJUSTE'): echo 'selected'; endif; ?>>AJUSTE (+/−)</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="<?php echo e(old('cantidad')); ?>" required>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Registrar</button></div>
    </div>
    <div class="form-text">En AJUSTE usa un número negativo para restar (ej. −3 por pérdida o daño).</div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="text-end">Stock</th><th>Estado</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->nombre); ?></td>
            <td><?php echo e($p->categoria->nombre); ?></td>
            <td><?php echo e($p->marca->nombre); ?></td>
            <td><?php echo e($p->presentacion->nombre); ?></td>
            <td class="text-end"><?php echo e($p->stock); ?></td>
            <td>
                <?php if($p->bajo_stock): ?> <span class="badge bg-warning text-dark">Bajo stock</span>
                <?php else: ?> <span class="badge bg-success">OK</span> <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted">Sin registros.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($productos->links('pagination::bootstrap-5')); ?>


<h5 class="mt-4">Últimos movimientos</h5>
<table class="table table-sm bg-white">
    <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th class="text-end">Cantidad</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($m->fecha->format('d/m/Y H:i')); ?></td>
            <td><?php echo e($m->producto->nombre); ?></td>
            <td>
                <span class="badge <?php echo e($m->tipo_mov === 'ENTRADA' ? 'bg-success' : ($m->tipo_mov === 'SALIDA' ? 'bg-danger' : 'bg-secondary')); ?>"><?php echo e($m->tipo_mov); ?></span>
            </td>
            <td class="text-end"><?php echo e($m->cantidad); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\inventario\index.blade.php ENDPATH**/ ?>