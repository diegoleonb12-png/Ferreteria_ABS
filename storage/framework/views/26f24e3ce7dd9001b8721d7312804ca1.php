<?php $__env->startSection('content'); ?>
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="mb-3">Crear cuenta</h4>
                <form method="POST" action="<?php echo e(route('register')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre</label>
                            <input name="nombre" class="form-control" value="<?php echo e(old('nombre')); ?>" maxlength="100" required autofocus>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Apellido</label>
                            <input name="apellido" class="form-control" value="<?php echo e(old('apellido')); ?>" maxlength="100" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono (será tu usuario)</label>
                        <input name="telefono" class="form-control" value="<?php echo e(old('telefono')); ?>" pattern="[0-9]{7,15}"
                               title="Solo números, entre 7 y 15 dígitos" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" minlength="8"
                               pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" title="Mínimo 8 caracteres, con letras y números" required>
                        <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Registrarme</button>
                    <div class="text-center mt-3"><a href="<?php echo e(route('login')); ?>">¿Ya tienes cuenta? Inicia sesión</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views\auth\register.blade.php ENDPATH**/ ?>