<?php $__env->startSection('title', 'Leaves'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Leaves</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Leaves</li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('leaves.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> New Leave
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="leavesTable">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($leave->code); ?></td>
                        <td><?php echo e($leave->employee?->first_name); ?> <?php echo e($leave->employee?->last_name); ?></td>
                        <td><?php echo e($leave->leaveType?->name ?? 'N/A'); ?></td>
                        <td><?php echo e($leave->start_date ? $leave->start_date->format('M d, Y') : 'N/A'); ?></td>
                        <td><?php echo e($leave->end_date ? $leave->end_date->format('M d, Y') : 'N/A'); ?></td>
                        <td><?php echo e($leave->days); ?></td>
                        <td>
                            <?php
                                $statusClasses = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger', 'cancelled' => 'secondary', 'taken' => 'info'];
                                $statusClass = $statusClasses[$leave->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($statusClass); ?>"><?php echo e(ucfirst($leave->status)); ?></span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('leaves.show', $leave)); ?>" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if($leave->status == 'pending'): ?>
                                    <form action="<?php echo e(route('leaves.approve', $leave)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Approve this leave?')"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    <form action="<?php echo e(route('leaves.reject', $leave)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this leave?')"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                <?php endif; ?>
                                <a href="<?php echo e(route('leaves.edit', $leave)); ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                    onclick="confirmDialog(
                                        'Delete Leave',
                                        'Are you sure you want to delete leave <?php echo e($leave->code); ?>?',
                                        function() { document.getElementById('delete-form-<?php echo e($leave->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($leave->id); ?>" action="<?php echo e(route('leaves.destroy', $leave)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center">No leaves found.</td>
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
        $('#leavesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/leaves/index.blade.php ENDPATH**/ ?>