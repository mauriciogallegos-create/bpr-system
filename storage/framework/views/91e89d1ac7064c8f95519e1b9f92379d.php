<?php $__env->startSection('title', $department->name); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e($department->name); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('departments.index')); ?>">Departments</a></li>
                    <li class="breadcrumb-item active"><?php echo e($department->name); ?></li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Department Details</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 120px;">Name</th>
                        <td><?php echo e($department->name); ?></td>
                    </tr>
                    <tr>
                        <th>Code</th>
                        <td><?php echo e($department->code); ?></td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td><?php echo e($department->description ?? 'N/A'); ?></td>
                    </tr>
                    <tr>
                        <th>Created</th>
                        <td><?php echo e($department->created_at ? $department->created_at->format('M d, Y') : 'N/A'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Statistics</div>
            <div class="card-body">
                <p class="mb-1"><strong>Total Positions:</strong> <?php echo e($department->positions_count ?? 0); ?></p>
                <p class="mb-1"><strong>Total Employees:</strong> <?php echo e($department->employees_count ?? 0); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="<?php echo e(route('departments.edit', $department)); ?>" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            'Delete Department',
            'Are you sure you want to delete <?php echo e($department->name); ?>?',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> Delete
    </button>
    <a href="<?php echo e(route('departments.index')); ?>" class="btn btn-secondary">Back</a>
</div>

<form id="delete-form" action="<?php echo e(route('departments.destroy', $department)); ?>" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/departments/show.blade.php ENDPATH**/ ?>