<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Reporte de inventario</title>
<?php echo $__env->make('reportes._estilos', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head><body>
<h1>Reporte de inventario — Ferretería ABS Chipaque</h1>
<div class="sub">Generado: <?php echo e(now()->format('d/m/Y H:i')); ?> · Se marca "REABASTECER" con stock ≤ <?php echo e(\App\Models\Producto::STOCK_MINIMO); ?>. Los productos con menos stock aparecen primero.</div>
<table>
    <thead><tr><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="r">Stock</th><th class="r">Valor</th><th>Estado</th></tr></thead>
    <tbody>
    <?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($p->nombre); ?></td>
            <td><?php echo e($p->categoria->nombre); ?></td>
            <td><?php echo e($p->marca->nombre); ?></td>
            <td><?php echo e($p->presentacion->nombre); ?></td>
            <td class="r"><?php echo e($p->stock); ?></td>
            <td class="r">$<?php echo e(number_format($p->stock * $p->precio, 0, ',', '.')); ?></td>
            <td class="<?php echo e($p->bajo_stock ? 'low' : ''); ?>"><?php echo e($p->bajo_stock ? 'REABASTECER' : 'OK'); ?></td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
    <tfoot><tr><td colspan="5" class="r b">Valor total del inventario</td><td class="r b">$<?php echo e(number_format($valorTotal, 0, ',', '.')); ?></td><td></td></tr></tfoot>
</table>
</body></html>
<?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\reportes\inventario.blade.php ENDPATH**/ ?>