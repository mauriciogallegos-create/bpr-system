<?php $__env->startSection('title', 'Schedules'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Schedules</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Schedules</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('schedules.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> New Schedule
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="schedulesTable">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Shift</th>
                        <th>Effective From</th>
                        <th>Effective To</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($schedule->employee?->full_name ?? $schedule->employee?->first_name . ' ' . $schedule->employee?->last_name ?? 'N/A'); ?></td>
                        <td><?php echo e($schedule->shift?->name ?? 'N/A'); ?></td>
                        <td><?php echo e($schedule->effective_from ? \Carbon\Carbon::parse($schedule->effective_from)->format('M d, Y') : 'N/A'); ?></td>
                        <td><?php echo e($schedule->effective_to ? \Carbon\Carbon::parse($schedule->effective_to)->format('M d, Y') : 'N/A'); ?></td>
                        <td>
                            <span class="badge bg-<?php echo e($schedule->is_active ? 'success' : 'secondary'); ?>">
                                <?php echo e($schedule->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('schedules.show', $schedule)); ?>" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('schedules.edit', $schedule)); ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDialog(
                                        'Delete Schedule',
                                        'Are you sure you want to delete this schedule?',
                                        function() { document.getElementById('delete-form-<?php echo e($schedule->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($schedule->id); ?>" action="<?php echo e(route('schedules.destroy', $schedule)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center">No schedules found.</td>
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
        $('#schedulesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/schedules/index.blade.php ENDPATH**/ ?>