<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Productos</h3>
    <a href="<?php echo e(route('productos.create')); ?>" class="btn btn-primary">Nuevo producto</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Buscar por nombre"></div>
    <div class="col-md-3">
        <select name="id_categoria" class="form-select">
            <option value="">Todas las categorías</option>
            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id_categoria); ?>" <?php if(request('id_categoria') == $c->id_categoria): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="id_marca" class="form-select">
            <option value="">Todas las marcas</option>
            <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m->id_marca); ?>" <?php if(request('id_marca') == $m->id_marca): echo 'selected'; endif; ?>><?php echo e($m->nombre); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filtrar</button></div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Producto</th><th>Categoría</th><th>Marca</th><th>Presentación</th><th class="text-end">Precio</th><th class="text-end">Stock</th><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($p->id_producto); ?></td>
            <td><?php echo e($p->nombre); ?></td>
            <td><?php echo e($p->categoria->nombre); ?></td>
            <td><?php echo e($p->marca->nombre); ?></td>
            <td><?php echo e($p->presentacion->nombre); ?></td>
            <td class="text-end">$<?php echo e(number_format($p->precio, 0, ',', '.')); ?></td>
            <td class="text-end"><?php echo e($p->stock); ?> <?php if($p->bajo_stock): ?> <span class="badge bg-warning text-dark">Bajo</span> <?php endif; ?></td>
            <td class="text-end">
                <a href="<?php echo e(route('productos.edit', $p)); ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                <form method="POST" action="<?php echo e(route('productos.destroy', $p)); ?>" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center text-muted">Sin productos.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php echo e($productos->links('pagination::bootstrap-5')); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\productos\index.blade.php ENDPATH**/ ?>