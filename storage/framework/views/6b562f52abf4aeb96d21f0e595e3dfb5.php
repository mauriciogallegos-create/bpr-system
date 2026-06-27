<?php $__env->startSection('title', __('Employee Documents')); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1><?php echo e(__('Employee Documents')); ?></h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>"><?php echo e(__('Dashboard')); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo e(__('Employee Documents')); ?></li>
                </ol>
            </nav>
        </div>
        <a href="<?php echo e(route('employee-documents.create')); ?>" class="btn btn-bpr-primary">
            <i class="bi bi-plus-lg"></i> <?php echo e(__('New Document')); ?>

        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if($documents->count() > 0): ?>
        <div class="table-responsive">
            <table class="table" id="documentsTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('Employee')); ?></th>
                        <th><?php echo e(__('Document Type')); ?></th>
                        <th><?php echo e(__('Title')); ?></th>
                        <th><?php echo e(__('File Name')); ?></th>
                        <th><?php echo e(__('File Size')); ?></th>
                        <th><?php echo e(__('Expiry Date')); ?></th>
                        <th><?php echo e(__('Status')); ?></th>
                        <th><?php echo e(__('Actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($document->employee?->first_name); ?> <?php echo e($document->employee?->last_name); ?></td>
                        <td><?php echo e($document->documentType?->name ?? __('N/A')); ?></td>
                        <td><?php echo e($document->title); ?></td>
                        <td><?php echo e($document->file_name ?? __('N/A')); ?></td>
                        <td><?php echo e($document->file_size ? number_format($document->file_size / 1024, 1) . ' KB' : __('N/A')); ?></td>
                        <td><?php echo e($document->expiry_date ? $document->expiry_date->format('M d, Y') : __('N/A')); ?></td>
                        <td>
                            <?php
                                $isExpired = $document->expiry_date && $document->expiry_date->isPast();
                            ?>
                            <span class="badge bg-<?php echo e($isExpired ? 'danger' : 'success'); ?>">
                                <?php echo e($isExpired ? __('Expired') : __('Active')); ?>

                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('employee-documents.show', $document)); ?>" class="btn btn-sm btn-outline-info" title="<?php echo e(__('View')); ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?php echo e(route('employee-documents.edit', $document)); ?>" class="btn btn-sm btn-outline-primary" title="<?php echo e(__('Edit')); ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('Delete')); ?>"
                                    onclick="confirmDialog(
                                        '<?php echo e(__('Delete Document')); ?>',
                                        '<?php echo e(__('Are you sure you want to delete :name?', ['name' => $document->title])); ?>',
                                        function() { document.getElementById('delete-form-<?php echo e($document->id); ?>').submit(); }
                                    )">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-<?php echo e($document->id); ?>" action="<?php echo e(route('employee-documents.destroy', $document)); ?>" method="POST" class="d-none">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <?php echo e($documents->links()); ?>

        </div>
        <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
            <p class="mt-3 mb-3"><?php echo e(__('No documents found.')); ?></p>
            <a href="<?php echo e(route('employee-documents.create')); ?>" class="btn btn-bpr-primary">
                <i class="bi bi-plus-lg"></i> <?php echo e(__('Upload First Document')); ?>

            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        try {
            $('#documentsTable').DataTable({
                responsive: true,
                order: [[0, 'asc']],
                language: { emptyTable: '<?php echo e(__('No documents found.')); ?>' }
            });
        } catch (e) {
            console.warn('DataTable init skipped:', e.message);
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/employee-documents/index.blade.php ENDPATH**/ ?>