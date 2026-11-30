<?php $__env->startSection('title', 'Beérkezett üzenetek'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Beérkezett üzenetek (fordított időrendben)</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Küldés ideje</th>
                        <th>Küldő neve</th>
                        <th>E-mail cím</th>
                        <th>Tárgy</th>
                        <th>Üzenet szövege</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $uzenetek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uzenet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-nowrap"><?php echo e($uzenet->created_at->format('Y. m. d. H:i:s')); ?></td>
                            <td><?php echo e($uzenet->nev); ?></td>
                            <td><?php echo e($uzenet->email); ?></td>
                            <td><strong><?php echo e($uzenet->targy); ?></strong></td>
                            <td><?php echo e($uzenet->uzenet); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Még nem érkezett üzenet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\muveszfilm\resources\views/uzenetek.blade.php ENDPATH**/ ?>