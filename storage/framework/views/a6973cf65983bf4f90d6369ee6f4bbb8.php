<?php $__env->startSection('title', 'Evaluation Criteria'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Evaluation Criteria</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Evaluation Criteria</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('evaluation-criteria.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> New Criterion
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="criteriaTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Max Score</th>
                        <th>Weight</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($criterion->name); ?></td>
                        <td><?php echo e($criterion->code); ?></td>
                        <td><?php echo e($criterion->max_score); ?></td>
                        <td><?php echo e($criterion->weight); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($criterion->is_active ? 'success' : 'secondary'); ?>">
                                <?php echo e($criterion->is_active ? 'Yes' : 'No'); ?>

                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('evaluation-criteria.show', $criterion)); ?>" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('evaluation-criteria.edit', $criterion)); ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDialog(
                                        'Delete Criterion',
                                        'Are you sure you want to delete <?php echo e($criterion->name); ?>?',
                                        function() { document.getElementById('delete-form-<?php echo e($criterion->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($criterion->id); ?>" action="<?php echo e(route('evaluation-criteria.destroy', $criterion)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">No criteria found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        $('#criteriaTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/evaluation-criteria/index.blade.php ENDPATH**/ ?>