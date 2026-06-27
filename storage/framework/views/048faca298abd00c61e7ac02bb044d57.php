<?php $__env->startSection('title', __('Branches')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Branches')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Branches')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('branches.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Branch')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="branchesTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Name')); ?></th>
                        <th><?php echo e(__('Code')); ?></th>
                        <th><?php echo e(__('City')); ?></th>
                        <th><?php echo e(__('Phone')); ?></th>
                        <th><?php echo e(__('Status')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($branch->name); ?></td>
                        <td><?php echo e($branch->code); ?></td>
                        <td><?php echo e($branch->city); ?></td>
                        <td><?php echo e($branch->phone); ?></td>
                        <td>
                            <?php
                                $statusClasses = ['active' => 'success', 'inactive' => 'secondary'];
                                $statusClass = $statusClasses[$branch->status] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo e($statusClass); ?>"><?php echo e(__(ucfirst($branch->status))); ?></span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('branches.show', $branch)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('branches.edit', $branch)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__("Delete Branch")); ?>',
                                        '<?php echo e(__("Are you sure you want to delete :name?", ["name" => $branch->name])); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($branch->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($branch->id); ?>" action="<?php echo e(route('branches.destroy', $branch)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center"><?php echo e(__('No branches found.')); ?></td>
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
        $('#branchesTable').DataTable({
            responsive: true,
            order: [[0, 'asc']]
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/branches/index.blade.php ENDPATH**/ ?>