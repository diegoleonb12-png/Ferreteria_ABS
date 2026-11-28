<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Reporte de ventas</title>
<?php echo $__env->make('reportes._estilos', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head><body>
<h1>Reporte de ventas — Ferretería ABS Chipaque</h1>
<div class="sub">
    Periodo: <?php echo e($desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'inicio'); ?>

    a <?php echo e($hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'hoy'); ?>

    · Generado: <?php echo e(now()->format('d/m/Y H:i')); ?>

</div>

<table>
    <thead><tr><th>#</th><th>Fecha</th><th>Vendedor</th><th>Pago</th><th class="r">Total</th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $ventas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($v->id_venta); ?></td>
            <td><?php echo e($v->fecha->format('d/m/Y H:i')); ?></td>
            <td><?php echo e($v->usuario->nombre_completo); ?></td>
            <td><?php echo e($v->metodoPago->nombre); ?></td>
            <td class="r">$<?php echo e(number_format($v->total, 0, ',', '.')); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5">No hay ventas en el periodo.</td></tr>
    <?php endif; ?>
    </tbody>
    <tfoot><tr><td colspan="4" class="r b">Total general</td><td class="r b">$<?php echo e(number_format($total, 0, ',', '.')); ?></td></tr></tfoot>
</table>

<h2>Resumen por método de pago</h2>
<table>
    <thead><tr><th>Método</th><th class="r">Ventas</th><th class="r">Total</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $porMetodo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nombre => $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr><td><?php echo e($nombre); ?></td><td class="r"><?php echo e($d['cantidad']); ?></td><td class="r">$<?php echo e(number_format($d['total'], 0, ',', '.')); ?></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
</body></html>
<?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\reportes\ventas.blade.php ENDPATH**/ ?>