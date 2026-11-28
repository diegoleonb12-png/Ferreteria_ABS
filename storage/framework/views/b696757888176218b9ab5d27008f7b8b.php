<?php $__env->startSection('content'); ?>
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-1">Ferretería ABS Chipaque</h4>
                <p class="text-muted">Iniciar sesión</p>
                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input name="telefono" class="form-control" value="<?php echo e(old('telefono')); ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                    <div class="text-center mt-3"><a href="<?php echo e(route('password.request')); ?>">¿Olvidaste tu contraseña?</a></div>
                    <div class="text-center mt-3"><a href="<?php echo e(route('register')); ?>">¿No tienes cuenta? Regístrate</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views/auth/login.blade.php ENDPATH**/ ?>