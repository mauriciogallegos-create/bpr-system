<?php $__env->startSection('title', 'Evaluations'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Evaluations</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Evaluations</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('evaluations.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> New Evaluation
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="evaluationsTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Employee</th>
                        <th>Evaluator</th>
                        <th>Date</th>
                        <th>Period</th>
                        <th>Overall Score</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $evaluations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evaluation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($evaluation->code); ?></td>
                        <td><?php echo e($evaluation->employee?->first_name); ?> <?php echo e($evaluation->employee?->last_name); ?></td>
                        <td><?php echo e($evaluation->evaluator?->first_name); ?> <?php echo e($evaluation->evaluator?->last_name); ?></td>
                        <td><?php echo e($evaluation->evaluation_date ? $evaluation->evaluation_date->format('M d, Y') : 'N/A'); ?></td>
                        <td><?php echo e($evaluation->period); ?></td>
                        <td><?php echo e($evaluation->overall_score ?? 'N/A'); ?></td>
                        <td>
                            <?php
                                $ratingClasses = ['excellent' => 'success', 'good' => 'info', 'average' => 'warning', 'below_average' => 'warning', 'poor' => 'danger'];
                                $ratingClass = $ratingClasses[$evaluation->rating] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($ratingClass); ?>"><?php echo e($evaluation->rating ? ucfirst(str_replace('_', ' ', $evaluation->rating)) : 'N/A'); ?></span>
                        </td>
                        <td>
                            <?php
                                $statusClasses = ['pending' => 'secondary', 'in_progress' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
                                $statusClass = $statusClasses[$evaluation->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($statusClass); ?>"><?php echo e(ucfirst($evaluation->status)); ?></span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('evaluations.show', $evaluation)); ?>" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('evaluations.edit', $evaluation)); ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDialog(
                                        'Delete Evaluation',
                                        'Are you sure you want to delete evaluation <?php echo e($evaluation->code); ?>?',
                                        function() { document.getElementById('delete-form-<?php echo e($evaluation->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($evaluation->id); ?>" action="<?php echo e(route('evaluations.destroy', $evaluation)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center">No evaluations found.</td>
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
        $('#evaluationsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/evaluations/index.blade.php ENDPATH**/ ?>