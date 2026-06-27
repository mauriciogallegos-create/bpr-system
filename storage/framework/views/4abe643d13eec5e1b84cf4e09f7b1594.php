<?php $__env->startSection('title', __('Leave Types')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Leave Types')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Leave Types')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('leave-types.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Leave Type')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="leaveTypesTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Name')); ?></th>
                        <th><?php echo e(__('Code')); ?></th>
                        <th><?php echo e(__('Max Days/Year')); ?></th>
                        <th><?php echo e(__('Requires Approval')); ?></th>
                        <th><?php echo e(__('Paid')); ?></th>
                        <th><?php echo e(__('Color')); ?></th>
                        <th><?php echo e(__('Active')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leaveType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($leaveType->name); ?></td>
                        <td><?php echo e($leaveType->code); ?></td>
                        <td><?php echo e($leaveType->max_days_per_year); ?></td>
                        <td>
                            <?php if($leaveType->requires_approval): ?>
                                <span class="badge bg-success"><?php echo e(__('Yes')); ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e(__('No')); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($leaveType->is_paid): ?>
                                <span class="badge bg-success"><?php echo e(__('Yes')); ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e(__('No')); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge" style="background-color: <?php echo e($leaveType->color); ?>; color: #fff;">
                                <i class="bi bi-circle-fill me-1"></i> <?php echo e($leaveType->color); ?>

                            </span>
                        </td>
                        <td>
                            <?php if($leaveType->is_active): ?>
                                <span class="badge bg-success"><?php echo e(__('Active')); ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e(__('Inactive')); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('leave-types.show', $leaveType)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('leave-types.edit', $leaveType)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__('Delete Leave Type')); ?>',
                                        '<?php echo e(__('Are you sure you want to delete :name?', ['name' => $leaveType->name])); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($leaveType->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($leaveType->id); ?>" action="<?php echo e(route('leave-types.destroy', $leaveType)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center"><?php echo e(__('No leave types found.')); ?></td>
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
        $('#leaveTypesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/leave-types/index.blade.php ENDPATH**/ ?>