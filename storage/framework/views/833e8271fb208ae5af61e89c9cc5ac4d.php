<?php $__env->startSection('title', __('Vacations')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Vacations')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Vacations')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('vacations.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Vacation')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="vacationsTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Code')); ?></th>
                        <th><?php echo e(__('Employee')); ?></th>
                        <th><?php echo e(__('Start Date')); ?></th>
                        <th><?php echo e(__('End Date')); ?></th>
                        <th><?php echo e(__('Days')); ?></th>
                        <th><?php echo e(__('Status')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $vacations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vacation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($vacation->code); ?></td>
                        <td><?php echo e($vacation->employee?->first_name); ?> <?php echo e($vacation->employee?->last_name); ?></td>
                        <td><?php echo e($vacation->start_date ? $vacation->start_date->format('M d, Y') : __('N/A')); ?></td>
                        <td><?php echo e($vacation->end_date ? $vacation->end_date->format('M d, Y') : __('N/A')); ?></td>
                        <td><?php echo e($vacation->days); ?></td>
                        <td>
                            <?php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary'];
                                $statusClass = $statusClasses[$vacation->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($statusClass); ?>"><?php echo e(__(ucfirst($vacation->status))); ?></span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('vacations.show', $vacation)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if($vacation->status == 'pending'): ?>
                                    <form action="<?php echo e(route('vacations.approve', $vacation)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('<?php echo e(__('Approve this vacation?')); ?>')"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="<?php echo e(route('vacations.reject', $vacation)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('<?php echo e(__('Reject this vacation?')); ?>')"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?php echo e(route('vacations.edit', $vacation)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__('Delete Vacation')); ?>',
                                        '<?php echo e(__('Are you sure you want to delete vacation :code?', ['code' => $vacation->code])); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($vacation->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($vacation->id); ?>" action="<?php echo e(route('vacations.destroy', $vacation)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center"><?php echo e(__('No vacations found.')); ?></td>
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
        $('#vacationsTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/vacations/index.blade.php ENDPATH**/ ?>