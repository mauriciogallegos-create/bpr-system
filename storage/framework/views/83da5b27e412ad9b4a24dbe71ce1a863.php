<?php $__env->startSection('title', __('Attendance')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Attendance')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Attendance')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('attendances.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Attendance')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="attendancesTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Date')); ?></th>
                        <th><?php echo e(__('Employee')); ?></th>
                        <th><?php echo e(__('Check In')); ?></th>
                        <th><?php echo e(__('Check Out')); ?></th>
                        <th><?php echo e(__('Status')); ?></th>
                        <th><?php echo e(__('Late Mins')); ?></th>
                        <th><?php echo e(__('Overtime Mins')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($attendance->date ? \Carbon\Carbon::parse($attendance->date)->format('M d, Y') : __('N/A')); ?></td>
                        <td><?php echo e($attendance->employee?->full_name ?? $attendance->employee?->first_name . ' ' . $attendance->employee?->last_name ?? __('N/A')); ?></td>
                        <td><?php echo e($attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : __('N/A')); ?></td>
                        <td><?php echo e($attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : __('N/A')); ?></td>
                        <td>
                            <?php
                                $statusColors = [
                                    'present' => 'success',
                                    'late' => 'warning',
                                    'overtime' => 'info',
                                    'absent' => 'danger',
                                    'half_day' => 'secondary',
                                    'holiday' => 'primary',
                                    'permit' => 'dark',
                                ];
                                $badgeClass = $statusColors[$attendance->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($badgeClass); ?>"><?php echo e(__(ucfirst(str_replace('_', ' ', $attendance->status)))); ?></span>
                        </td>
                        <td><?php echo e($attendance->late_minutes ?? 0); ?></td>
                        <td><?php echo e($attendance->overtime_minutes ?? 0); ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('attendances.show', $attendance)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('attendances.edit', $attendance)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__('Delete Attendance')); ?>',
                                        '<?php echo e(__('Are you sure you want to delete this attendance record?')); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($attendance->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($attendance->id); ?>" action="<?php echo e(route('attendances.destroy', $attendance)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center"><?php echo e(__('No attendance records found.')); ?></td>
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
        $('#attendancesTable').DataTable({
            responsive: true,
            order: [[0, 'desc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/attendances/index.blade.php ENDPATH**/ ?>