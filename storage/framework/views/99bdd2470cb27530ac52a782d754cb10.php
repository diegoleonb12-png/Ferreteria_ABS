
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Crear nueva contraseña</h4>
                <form method="POST" action="<?php echo e(route('password.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña</label>
                        <input type="password" name="password" id="password" class="form-control"
                               minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).{8,}"
                               title="Mínimo 8 caracteres, con letras y números" required autofocus>
                        <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Guardar contraseña</button>
                    <div class="text-center mt-3"><a href="<?php echo e(route('login')); ?>">Cancelar</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views/auth/reset-password.blade.php ENDPATH**/ ?>