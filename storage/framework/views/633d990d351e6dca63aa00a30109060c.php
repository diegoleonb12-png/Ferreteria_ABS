<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Venta #<?php echo e($venta->id_venta); ?></h3>
    <div>
        <a href="<?php echo e(route('reportes.factura', $venta)); ?>" target="_blank" class="btn btn-outline-danger">Factura PDF</a>
        <a href="<?php echo e(route('ventas.edit', $venta)); ?>" class="btn btn-outline-primary">Editar</a>
        <a href="<?php echo e(route('ventas.index')); ?>" class="btn btn-outline-secondary">Volver</a>
    </div>
</div>
<div class="card card-body mb-3">
    <div><strong>Fecha:</strong> <?php echo e($venta->fecha->format('d/m/Y H:i')); ?></div>
    <div><strong>Vendedor:</strong> <?php echo e($venta->usuario->nombre_completo); ?></div>
    <div><strong>Método de pago:</strong> <?php echo e($venta->metodoPago->nombre); ?></div>
</div>
<table class="table bg-white">
    <thead><tr><th>Producto</th><th class="text-end">Cantidad</th><th class="text-end">Precio unitario</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $venta->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($d->producto->nombre); ?></td>
            <td class="text-end"><?php echo e($d->cantidad); ?></td>
            <td class="text-end">$<?php echo e(number_format($d->precio_unitario, 0, ',', '.')); ?></td>
            <td class="text-end">$<?php echo e(number_format($d->subtotal, 0, ',', '.')); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">$<?php echo e(number_format($venta->total, 0, ',', '.')); ?></th></tr></tfoot>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\ventas\show.blade.php ENDPATH**/ ?>