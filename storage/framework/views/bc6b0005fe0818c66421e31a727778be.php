<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Factura #<?php echo e($venta->id_venta); ?></title>
<?php echo $__env->make('reportes._estilos', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head><body>
<h1>Ferretería ABS Chipaque — Factura #<?php echo e($venta->id_venta); ?></h1>
<div class="sub">
    Fecha: <?php echo e($venta->fecha->format('d/m/Y H:i')); ?> · Vendedor: <?php echo e($venta->usuario->nombre_completo); ?>

    · Pago: <?php echo e($venta->metodoPago->nombre); ?>

</div>
<table>
    <thead><tr><th>Producto</th><th class="r">Cant.</th><th class="r">Precio unit.</th><th class="r">Subtotal</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $venta->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($d->producto->nombre); ?></td>
            <td class="r"><?php echo e($d->cantidad); ?></td>
            <td class="r">$<?php echo e(number_format($d->precio_unitario, 0, ',', '.')); ?></td>
            <td class="r">$<?php echo e(number_format($d->subtotal, 0, ',', '.')); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot><tr><td colspan="3" class="r b">TOTAL</td><td class="r b">$<?php echo e(number_format($venta->total, 0, ',', '.')); ?></td></tr></tfoot>
</table>
<p>¡Gracias por su compra!</p>
</body></html>
<?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\reportes\factura.blade.php ENDPATH**/ ?>