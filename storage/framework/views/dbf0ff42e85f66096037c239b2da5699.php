<?php $__env->startSection('content'); ?>
<h3><?php echo e($producto->exists ? 'Editar' : 'Nuevo'); ?> producto</h3>
<form method="POST" class="card card-body mt-3"
      action="<?php echo e($producto->exists ? route('productos.update', $producto) : route('productos.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($producto->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" maxlength="150" value="<?php echo e(old('nombre', $producto->nombre)); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="2"><?php echo e(old('descripcion', $producto->descripcion)); ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Categoría</label>
            <select name="id_categoria" class="form-select" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id_categoria); ?>" <?php if(old('id_categoria', $producto->id_categoria) == $c->id_categoria): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Marca</label>
            <select name="id_marca" class="form-select" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($m->id_marca); ?>" <?php if(old('id_marca', $producto->id_marca) == $m->id_marca): echo 'selected'; endif; ?>><?php echo e($m->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Presentación</label>
            <select name="id_presentacion" class="form-select" required>
                <option value="">Seleccione…</option>
                <?php $__currentLoopData = $presentaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id_presentacion); ?>" <?php if(old('id_presentacion', $producto->id_presentacion) == $p->id_presentacion): echo 'selected'; endif; ?>><?php echo e($p->nombre); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?php echo e(old('precio', $producto->precio)); ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Stock</label>
            <input type="number" min="0" name="stock" class="form-control" value="<?php echo e(old('stock', $producto->stock ?? 0)); ?>" required>
            <?php if($producto->exists): ?>
                <div class="form-text">Si cambias el stock aquí se registra un movimiento de AJUSTE.</div>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <button class="btn btn-primary">Guardar</button>
        <a href="<?php echo e(route('productos.index')); ?>" class="btn btn-link">Cancelar</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\productos\form.blade.php ENDPATH**/ ?>