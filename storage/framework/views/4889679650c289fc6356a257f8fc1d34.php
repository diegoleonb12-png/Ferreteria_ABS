<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Ferretería ABS Chipaque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php if(auth()->guard()->check()): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('ventas.index')); ?>">🔧 Ferretería ABS Chipaque</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('ventas.index')); ?>">Ventas</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('productos.index')); ?>">Productos</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('inventario.index')); ?>">Inventario</a></li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Catálogos</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('categorias.index')); ?>">Categorías</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('marcas.index')); ?>">Marcas</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('presentaciones.index')); ?>">Presentaciones</a></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('metodos-pago.index')); ?>">Métodos de pago</a></li>
                </ul>
            </li>
        </ul>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-flex align-items-center gap-2">
            <?php echo csrf_field(); ?>
            <span class="text-white-50 small"><?php echo e(auth()->user()->nombre_completo); ?></span>
            <button class="btn btn-outline-light btn-sm">Salir</button>
        </form>
    </div>
</nav>
<?php endif; ?>

<main class="container pb-5">
    <?php if(session('ok')): ?>    <div class="alert alert-success"><?php echo e(session('ok')); ?></div> <?php endif; ?>
    <?php if(session('error')): ?> <div class="alert alert-danger"><?php echo e(session('error')); ?></div> <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <li><?php echo e($e); ?></li> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

(function () {
    const mensaje = (el) => {
        const v = el.validity;
        if (v.valueMissing)    return 'Este campo es obligatorio.';
        if (v.tooShort)        return `Debe tener al menos ${el.minLength} caracteres.`;
        if (v.rangeUnderflow)  return `El valor mínimo es ${el.min}.`;
        if (v.rangeOverflow)   return `El valor máximo es ${el.max}.`;
        if (v.patternMismatch) return el.title || 'Formato no válido.';
        return el.validationMessage;
    };

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', (e) => {
            const p1 = form.querySelector('#password');
            const p2 = form.querySelector('#password_confirmation');
            if (p1 && p2) p2.setCustomValidity(p1.value !== p2.value ? 'Las contraseñas no coinciden.' : '');

            form.querySelectorAll('.invalid-feedback.js').forEach(n => n.remove());

            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
                form.querySelectorAll(':invalid').forEach(el => {
                    const msg = document.createElement('div');
                    msg.className = 'invalid-feedback js';
                    msg.textContent = mensaje(el);
                    el.insertAdjacentElement('afterend', msg);
                });
                form.classList.add('was-validated');
                form.querySelector(':invalid')?.focus();
            }
        });
    });
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\ferreteria-abs-chipaque\resources\views/layouts/app.blade.php ENDPATH**/ ?>