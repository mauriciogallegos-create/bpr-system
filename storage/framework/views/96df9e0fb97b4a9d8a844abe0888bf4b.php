<?php $__env->startSection('title', 'Audit Logs'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Audit Logs</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Audit Logs</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="auditLogsTable">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Model Type</th>
                        <th>Model ID</th>
                        <th>IP Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($log->created_at->format('M d, Y h:i A')); ?></td>
                        <td><?php echo e($log->user?->name ?? ($log->causer?->name ?? 'System')); ?></td>
                        <td>
                            <?php
                                $actionMap = ['created' => 'success', 'updated' => 'info', 'deleted' => 'danger', 'restored' => 'warning'];
                            ?>
                            <span class="badge bg-<?php echo e($actionMap[$log->event ?? $log->action] ?? 'secondary'); ?>">
                                <?php echo e(ucfirst($log->event ?? $log->action)); ?>

                            </span>
                        </td>
                        <td><code><?php echo e(class_basename($log->auditable_type ?? $log->subject_type ?? 'N/A')); ?></code></td>
                        <td><?php echo e($log->auditable_id ?? $log->subject_id ?? 'N/A'); ?></td>
                        <td><code><?php echo e($log->ip_address ?? $log->ip ?? '—'); ?></code></td>
                        <td>
                            <a href="<?php echo e(route('audit-logs.show', $log)); ?>" class="btn btn-sm btn-outline-info" title="View Details">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center">No audit logs found.</td>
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
        $('#auditLogsTable').DataTable({
            responsive: true,
            order: [[0, 'desc']],
            pageLength: 25
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/audit-logs/index.blade.php ENDPATH**/ ?>