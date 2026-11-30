<?php $__env->startSection('title', 'Adatbázis - Vetítések'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Előadások, filmek és mozik adatai</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Dátum</th>
                        <th>Film címe</th>
                        <th>Bemutatás éve</th>
                        <th>Hossz (perc)</th>
                        <th>Mozi neve</th>
                        <th>Város</th>
                        <th>Férőhely</th>
                        <th>Nézőszám</th>
                        <th>Bevétel (Ft)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $eloadasok; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eloadas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($eloadas->datum); ?></td>
                            <td><strong><?php echo e($eloadas->film->cim ?? '-'); ?></strong></td>
                            <td><?php echo e($eloadas->film->ev ?? '-'); ?></td>
                            <td><?php echo e($eloadas->film->hossz ?? '-'); ?> perc</td>
                            <td><?php echo e($eloadas->mozi->nev ?? '-'); ?></td>
                            <td><?php echo e($eloadas->mozi->varos ?? '-'); ?></td>
                            <td><?php echo e($eloadas->mozi->ferohely ?? '-'); ?> fő</td>
                            <td><?php echo e($eloadas->nezoszam); ?> fő</td>
                            <td><?php echo e(number_format($eloadas->bevetel, 0, ',', ' ')); ?> Ft</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Nincs megjeleníthető adat az adatbázisban.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($eloadasok->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\muveszfilm\resources\views/adatbazis.blade.php ENDPATH**/ ?>