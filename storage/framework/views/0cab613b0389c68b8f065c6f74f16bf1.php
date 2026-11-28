
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">Recuperar contraseña</h4>
                <p class="text-muted">Confirma los datos asociados a tu cuenta.</p>
                <form method="POST" action="<?php echo e(route('password.verify')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Teléfono registrado</label>
                        <input name="telefono" class="form-control" value="<?php echo e(old('telefono')); ?>"
                               pattern="[0-9]{7,15}" title="Solo números, entre 7 y 15 dígitos" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido registrado</label>
                        <input name="apellido" class="form-control" value="<?php echo e(old('apellido')); ?>" maxlength="100" required>
                    </div>
                    <button class="btn btn-primary w-100">Verificar datos</button>
                    <div class="text-center mt-3"><a href="<?php echo e(route('login')); ?>">Volver al inicio de sesión</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\auth\forgot-password.blade.php ENDPATH**/ ?>