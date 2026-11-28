<?php $__env->startSection('content'); ?>
<h3><?php echo e($registro->exists ? 'Editar' : 'Agregar'); ?> · <?php echo e($titulo); ?></h3>
<form method="POST" class="card card-body mt-3"
      action="<?php echo e($registro->exists ? route($ruta . '.update', $registro->getKey()) : route($ruta . '.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($registro->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" value="<?php echo e(old('nombre', $registro->nombre)); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"><?php echo e(old('descripcion', $registro->descripcion)); ?></textarea>
    </div>
    <div>
        <button class="btn btn-primary">Guardar</button>
        <a href="<?php echo e(route($ruta . '.index')); ?>" class="btn btn-link">Cancelar</a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\catalogos\form.blade.php ENDPATH**/ ?>