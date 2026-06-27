<?php $__env->startSection('title', 'Reports'); ?>

<?php $__env->startSection('content'); ?>
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Reports</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Reports</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-4 col-md-6">
        <a href="<?php echo e(route('reports.employees')); ?>" class="text-decoration-none">
            <div class="card kpi-card border-left-primary h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Employees Report</div>
                        <p class="text-muted small mb-0">View employee listing with export options</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="<?php echo e(route('reports.attendance')); ?>" class="text-decoration-none">
            <div class="card kpi-card border-left-success h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Attendance Report</div>
                        <p class="text-muted small mb-0">Attendance records with date range filter</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="<?php echo e(route('reports.departments')); ?>" class="text-decoration-none">
            <div class="card kpi-card border-left-info h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-info">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Department Report</div>
                        <p class="text-muted small mb-0">Department summaries with statistics</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="<?php echo e(route('reports.salaries')); ?>" class="text-decoration-none">
            <div class="card kpi-card border-left-warning h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-warning">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Salary Report</div>
                        <p class="text-muted small mb-0">Salary details and breakdowns</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="<?php echo e(route('reports.evaluations')); ?>" class="text-decoration-none">
            <div class="card kpi-card border-left-danger h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-danger">
                        <i class="bi bi-star"></i>
                    </div>
                    <div>
                        <div class="kpi-label">Evaluation Report</div>
                        <p class="text-muted small mb-0">Employee evaluation scores and ratings</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/reports/index.blade.php ENDPATH**/ ?>