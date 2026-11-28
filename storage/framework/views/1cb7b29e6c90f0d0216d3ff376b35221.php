<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ventas</h3>
    <a href="<?php echo e(route('ventas.create')); ?>" class="btn btn-primary">Nueva venta</a>
</div>

<form method="GET" target="_blank" class="row g-2 align-items-end mb-3">
    <div class="col-md-3"><label class="form-label small mb-0">Desde</label><input type="date" name="desde" class="form-control"></div>
    <div class="col-md-3"><label class="form-label small mb-0">Hasta</label><input type="date" name="hasta" class="form-control"></div>
    <div class="col-md-3"><button class="btn btn-outline-danger w-100" formaction="<?php echo e(route('reportes.ventas')); ?>">Reporte PDF</button></div>
    <div class="col-md-3"><button class="btn btn-outline-success w-100" formaction="<?php echo e(route('reportes.ventas.excel')); ?>">Reporte Excel</button></div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Fecha</th><th>Vendedor</th><th>Pago</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($v->id_venta); ?></td>
            <td><?php echo e($v->fecha->format('d/m/Y H:i')); ?></td>
            <td><?php echo e($v->usuario->nombre_completo); ?></td>
            <td><?php echo e($v->metodoPago->nombre); ?></td>
            <td class="text-end">$<?php echo e(number_format($v->total, 0, ',', '.')); ?></td>
            <td class="text-end">
                <a href="<?php echo e(route('ventas.show', $v)); ?>" class="btn btn-sm btn-outline-secondary">Ver</a>
                <a href="<?php echo e(route('ventas.edit', $v)); ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                <form method="POST" action="<?php echo e(route('ventas.destroy', $v)); ?>" class="d-inline" onsubmit="return confirm('¿Eliminar la venta? El stock volverá al inventario.')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted">Aún no hay ventas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($ventas->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views/ventas/index.blade.php ENDPATH**/ ?>