<?php $__env->startSection('title', 'Diagram - Látogatottság városonként'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h3 class="mb-0">Összesített nézőszám városonként</h3>
    </div>
    <div class="card-body">
        <div style="max-width: 900px; margin: 0 auto;">
            <canvas id="moziDiagram"></canvas>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('moziDiagram');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($varosok, 15, 512) ?>,
            datasets: [{
                label: 'Összes nézőszám (fő)',
                data: <?php echo json_encode($nezoszamok, 15, 512) ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\muveszfilm\resources\views/diagram.blade.php ENDPATH**/ ?>