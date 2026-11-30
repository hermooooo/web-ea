<?php $__env->startSection('title', 'Főoldal - Művészfilm Kht.'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-5 mb-4 bg-dark text-white rounded-3 shadow-sm">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold">Művészfilm Kht.</h1>
        <p class="col-md-9 fs-5">
            Társaságunk Magyarország számos városában üzemeltet hagyományos művészmozikat.
            Minden filmszínházunkban naponta legfeljebb egy válogatott vetítést tartunk,
            amelyek látogatottságáról és bevételi adatairól naprakész nyilvántartást vezetünk.
        </p>
        <a href="<?php echo e(route('adatbazis')); ?>" class="btn btn-primary btn-lg mt-2">Vetítési adatok megtekintése</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <h2 class="display-6 fw-bold text-primary"><?php echo e($filmekSzama); ?></h2>
                <h5 class="card-title">Katalogizált film</h5>
                <p class="card-text text-muted">Klasszikus és kortárs művészfilmek teljes adatbázisa.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <h2 class="display-6 fw-bold text-success"><?php echo e($mozikSzama); ?></h2>
                <h5 class="card-title">Partner mozi</h5>
                <p class="card-text text-muted">Országszerte működő filmszínházaink befogadóképességgel.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm text-center p-3">
            <div class="card-body">
                <h2 class="display-6 fw-bold text-warning"><?php echo e($eloadasokSzama); ?></h2>
                <h5 class="card-title">Rögzített előadás</h5>
                <p class="card-text text-muted">Pontos nézőszám- és bevételi statisztikák vetítésenként.</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-4">
    <h4>A rendszerről</h4>
    <p class="mb-0 text-secondary">
        A webalkalmazásban megtekintheti az egyes mozik műsorát, városok szerinti látogatottsági grafikonokat elemezhet,
        valamint a Kapcsolat menüponton keresztül közvetlen üzenetet küldhet üzemeltetőinknek.
    </p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\muveszfilm\resources\views/fooldal.blade.php ENDPATH**/ ?>