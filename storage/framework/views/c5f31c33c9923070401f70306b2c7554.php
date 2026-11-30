<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Művészfilm Kht.'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f5f7;
        }
        main {
            flex: 1;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        footer {
            background-color: #1f2428;
            color: #cfd4da;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('fooldal')); ?>">Művészfilm Kht.</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#fomenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="fomenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('fooldal') ? 'active' : ''); ?>" href="<?php echo e(route('fooldal')); ?>">Főoldal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('adatbazis') ? 'active' : ''); ?>" href="<?php echo e(route('adatbazis')); ?>">Adatbázis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('kapcsolat') ? 'active' : ''); ?>" href="<?php echo e(route('kapcsolat')); ?>">Kapcsolat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('diagram') ? 'active' : ''); ?>" href="<?php echo e(route('diagram')); ?>">Diagram</a>
                </li>

                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('uzenetek') ? 'active' : ''); ?>" href="<?php echo e(route('uzenetek')); ?>">Üzenetek</a>
                    </li>
                <?php endif; ?>

                <?php if(Auth::check() && Auth::user()->role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('filmek.*') ? 'active' : ''); ?>" href="<?php echo e(route('filmek.index')); ?>">CRUD</a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto">
                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>" href="<?php echo e(route('login')); ?>">Bejelentkezés</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>" href="<?php echo e(route('register')); ?>">Regisztráció</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item d-flex align-items-center me-3 text-light small">
                        Bejelentkezve: <strong class="ms-1"><?php echo e(Auth::user()->name); ?></strong>
                        (<?php echo e(Auth::user()->role === 'admin' ? 'Admin' : 'Regisztrált látogató'); ?>)
                    </li>
                    <li class="nav-item">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-light btn-sm">Kijelentkezés</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
    <?php if(session('siker')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('siker')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="py-3 mt-5">
    <div class="container text-center small">
        <p class="mb-1">Művészfilm Kht. - Országos Art Mozihálózat Nyilvántartó Rendszere</p>
        <p class="mb-0">Készítette: <strong>Mladenovic Hermina (D4YO8S)</strong></p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\muveszfilm\resources\views/layouts/app.blade.php ENDPATH**/ ?>