<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><?php echo e($titulo); ?></h3>
    <a href="<?php echo e(route($ruta . '.create')); ?>" class="btn btn-primary">Agregar</a>
</div>
<table class="table table-striped bg-white">
    <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($r->getKey()); ?></td>
            <td><?php echo e($r->nombre); ?></td>
            <td><?php echo e($r->descripcion); ?></td>
            <td class="text-end">
                <a href="<?php echo e(route($ruta . '.edit', $r->getKey())); ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form method="POST" action="<?php echo e(route($ruta . '.destroy', $r->getKey())); ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="4" class="text-center text-muted">Sin registros.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($registros->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\catalogos\index.blade.php ENDPATH**/ ?>