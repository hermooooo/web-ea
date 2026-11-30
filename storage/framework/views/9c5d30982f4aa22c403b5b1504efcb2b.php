<?php $__env->startSection('title', 'Filmek kezelése (CRUD)'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h1 class="mb-3">Filmek</h1>
        <p class="mb-4">
            <a href="<?php echo e(route('filmek.create')); ?>" class="btn btn-success btn-sm">Új filmet hozzáad</a>
        </p>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cím</th>
                        <th>Bemutatás éve</th>
                        <th>Hossz (perc)</th>
                        <th>Műveletek</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $filmek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $film): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($film->id); ?></td>
                            <td><?php echo e($film->cim); ?></td>
                            <td><?php echo e($film->ev); ?></td>
                            <td><?php echo e($film->hossz); ?></td>
                            <td>
                                <a href="<?php echo e(route('filmek.edit', $film->id)); ?>" class="me-2">Edit</a>
                                <form action="<?php echo e(route('filmek.destroy', $film->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Biztosan törli ezt a filmet?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-link p-0 text-danger align-baseline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <?php echo e($filmek->links('pagination::bootstrap-5')); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\muveszfilm\resources\views/filmek/index.blade.php ENDPATH**/ ?>