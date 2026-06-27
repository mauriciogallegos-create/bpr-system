<?php $__env->startSection('title', __('Employees')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Employees')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Employees')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Employee')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="employeesTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Code')); ?></th>
                        <th><?php echo e(__('Full Name')); ?></th>
                        <th><?php echo e(__('Email')); ?></th>
                        <th><?php echo e(__('Department')); ?></th>
                        <th><?php echo e(__('Position')); ?></th>
                        <th><?php echo e(__('Status')); ?></th>
                        <th><?php echo e(__('Salary')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($employee->code); ?></td>
                        <td><?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?></td>
                        <td><?php echo e($employee->email); ?></td>
                        <td><?php echo e($employee->department?->name ?? __('N/A')); ?></td>
                        <td><?php echo e($employee->position?->name ?? __('N/A')); ?></td>
                        <td>
                            <?php
                                $badgeClasses = ['active' => 'success', 'inactive' => 'secondary', 'suspended' => 'warning', 'terminated' => 'danger'];
                                $badgeClass = $badgeClasses[$employee->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($badgeClass); ?>"><?php echo e(__(ucfirst($employee->status))); ?></span>
                        </td>
                        <td><?php echo e($employee->salary ? number_format($employee->salary, 2) : __('N/A')); ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('employees.show', $employee)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__("Delete Employee")); ?>',
                                        '<?php echo e(__("Are you sure you want to delete :name?", ["name" => $employee->first_name . " " . $employee->last_name])); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($employee->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($employee->id); ?>" action="<?php echo e(route('employees.destroy', $employee)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center"><?php echo e(__('No employees found.')); ?></td>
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
        $('#employeesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/employees/index.blade.php ENDPATH**/ ?>