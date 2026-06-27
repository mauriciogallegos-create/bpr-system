<?php $__env->startSection('title', __('Dashboard') . ' - ' . config('app.name', 'BPR System')); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    
    <div class="row g-3 mb-4" id="kpiCards">
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Total Employees'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-people',
                'color' => 'primary',
                'percentage' => null,
                'link' => route('employees.index'),
                'id' => 'kpiTotalEmployees',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Active Employees'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-person-check',
                'color' => 'success',
                'percentage' => null,
                'id' => 'kpiActiveEmployees',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Present Today'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-calendar-check',
                'color' => 'info',
                'id' => 'kpiPresentToday',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Pending Leaves'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-file-earmark-text',
                'color' => 'warning',
                'id' => 'kpiPendingLeaves',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Upcoming Vacations'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-suitcase-lg',
                'color' => 'danger',
                'id' => 'kpiUpcomingVacations',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <?php echo $__env->make('partials.kpi-card', [
                'title' => __('Completed Trainings'),
                'value' => '<div class="skeleton skeleton-kpi"></div>',
                'icon' => 'bi-book-check',
                'color' => 'primary',
                'id' => 'kpiCompletedTrainings',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-fill me-2"></i><?php echo e(__('Employees by Department')); ?></span>
                </div>
                <div class="card-body">
                    <div id="chartEmployeesByDeptSkeleton" class="skeleton skeleton-chart"></div>
                    <canvas id="chartEmployeesByDept" height="280" style="display:none;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <span><i class="bi bi-pie-chart-fill me-2"></i><?php echo e(__('Employee Status')); ?></span>
                </div>
                <div class="card-body">
                    <div id="chartEmployeeStatusSkeleton" class="skeleton skeleton-chart"></div>
                    <canvas id="chartEmployeeStatus" height="280" style="display:none;"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-graph-up me-2"></i><?php echo e(__('Monthly Attendance (Last 6 Months)')); ?></span>
                </div>
                <div class="card-body">
                    <div id="chartMonthlyAttendanceSkeleton" class="skeleton skeleton-chart"></div>
                    <canvas id="chartMonthlyAttendance" height="260" style="display:none;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-star-fill me-2"></i><?php echo e(__('Avg Evaluation Scores by Department')); ?></span>
                </div>
                <div class="card-body">
                    <div id="chartEvalScoresSkeleton" class="skeleton skeleton-chart"></div>
                    <canvas id="chartEvalScores" height="260" style="display:none;"></canvas>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-lg-5">
            <div class="card">
                <div class="card-header">
                    <span><i class="bi bi-donut-fill me-2"></i><?php echo e(__('Leave Types Distribution')); ?></span>
                </div>
                <div class="card-body">
                    <div id="chartLeaveTypesSkeleton" class="skeleton skeleton-chart"></div>
                    <canvas id="chartLeaveTypes" height="260" style="display:none;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-trophy-fill me-2"></i><?php echo e(__('Top 5 Employees by Evaluation Score')); ?></span>
                    <a href="<?php echo e(route('evaluations.index')); ?>" class="btn btn-sm btn-bpr-primary">
                        <i class="bi bi-arrow-right"></i> <?php echo e(__('View All')); ?>

                    </a>
                </div>
                <div class="card-body p-0">
                    <div id="topEmployeesSkeleton">
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                    </div>
                    <div class="table-responsive" id="topEmployeesTableContainer" style="display:none;">
                        <table class="table table-hover mb-0" id="topEmployeesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th><?php echo e(__('Employee')); ?></th>
                                    <th><?php echo e(__('Department')); ?></th>
                                    <th><?php echo e(__('Score')); ?></th>
                                    <th><?php echo e(__('Rating')); ?></th>
                                </tr>
                            </thead>
                            <tbody id="topEmployeesBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-activity me-2"></i><?php echo e(__('Recent Activity')); ?></span>
                </div>
                <div class="card-body p-0">
                    <div id="recentActivitySkeleton">
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                        <div class="skeleton skeleton-table-row"></div>
                    </div>
                    <div class="list-group list-group-flush" id="recentActivity" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadKpiData();
        loadCharts();
        loadTopEmployees();
        loadRecentActivity();
    });

    function loadKpiData() {
        $.getJSON('/api/dashboard/kpi', function(data) {
            $('#kpiTotalEmployees .kpi-value').html(data.total_employees ?? 0);
            $('#kpiActiveEmployees .kpi-value').html(data.active_employees ?? 0);
            $('#kpiPresentToday .kpi-value').html(data.present_today ?? 0);
            $('#kpiPendingLeaves .kpi-value').html(data.pending_leaves ?? 0);
            $('#kpiUpcomingVacations .kpi-value').html(data.upcoming_vacations ?? 0);
            $('#kpiCompletedTrainings .kpi-value').html(data.completed_trainings ?? 0);

            if (data.total_employees && data.active_employees) {
                var pct = Math.round((data.active_employees / data.total_employees) * 100);
                $('#kpiActiveEmployees .kpi-percentage').text(pct + '%');
            }
        }).fail(function() {
            $('.kpi-value').html('---');
        });
    }

    function loadCharts() {
        $.getJSON('/api/dashboard/charts', function(data) {
            // Hide skeletons, show canvas
            $('[id$=Skeleton]').hide();
            $('canvas[id^=chart]').show();

            if (data.employees_by_department) {
                var deptCtx = document.getElementById('chartEmployeesByDept');
                if (deptCtx) {
                    new Chart(deptCtx, {
                        type: 'bar',
                        data: {
                            labels: data.employees_by_department.labels ?? [],
                            datasets: [{
                                label: '<?php echo e(__("Employees")); ?>',
                                data: data.employees_by_department.values ?? [],
                                backgroundColor: '#4e73df',
                                borderColor: '#4e73df',
                                borderWidth: 1,
                                borderRadius: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                        }
                    });
                }
            }

            if (data.employee_status) {
                var statusCtx = document.getElementById('chartEmployeeStatus');
                if (statusCtx) {
                    new Chart(statusCtx, {
                        type: 'pie',
                        data: {
                            labels: data.employee_status.labels ?? [],
                            datasets: [{
                                data: data.employee_status.values ?? [],
                                backgroundColor: ['#1cc88a', '#858796', '#f6c23e', '#e74a3b'],
                                hoverBorderColor: '#fff',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true } } }
                        }
                    });
                }
            }

            if (data.monthly_attendance) {
                var attCtx = document.getElementById('chartMonthlyAttendance');
                if (attCtx) {
                    new Chart(attCtx, {
                        type: 'line',
                        data: {
                            labels: data.monthly_attendance.labels ?? [],
                            datasets: [{
                                label: '<?php echo e(__("Present")); ?>',
                                data: data.monthly_attendance.present ?? [],
                                borderColor: '#1cc88a',
                                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                                fill: true,
                                tension: 0.3,
                            }, {
                                label: '<?php echo e(__("Absent")); ?>',
                                data: data.monthly_attendance.absent ?? [],
                                borderColor: '#e74a3b',
                                backgroundColor: 'rgba(231, 74, 59, 0.1)',
                                fill: true,
                                tension: 0.3,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { intersect: false, mode: 'index' },
                            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } } },
                            scales: { y: { beginAtZero: true } }
                        }
                    });
                }
            }

            if (data.evaluation_scores) {
                var evalCtx = document.getElementById('chartEvalScores');
                if (evalCtx) {
                    new Chart(evalCtx, {
                        type: 'bar',
                        data: {
                            labels: data.evaluation_scores.labels ?? [],
                            datasets: [{
                                label: '<?php echo e(__("Average Score")); ?>',
                                data: data.evaluation_scores.values ?? [],
                                backgroundColor: '#36b9cc',
                                borderColor: '#36b9cc',
                                borderWidth: 1,
                                borderRadius: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: { y: { beginAtZero: true, max: 5 } }
                        }
                    });
                }
            }

            if (data.leave_types) {
                var leaveCtx = document.getElementById('chartLeaveTypes');
                if (leaveCtx) {
                    new Chart(leaveCtx, {
                        type: 'doughnut',
                        data: {
                            labels: data.leave_types.labels ?? [],
                            datasets: [{
                                data: data.leave_types.values ?? [],
                                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
                                hoverBorderColor: '#fff',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: { legend: { position: 'bottom', labels: { padding: 12, usePointStyle: true } } }
                        }
                    });
                }
            }
        }).fail(function() {
            $('[id$=Skeleton]').hide();
            $('canvas[id^=chart]').show();
            console.warn('Could not load chart data.');
        });
    }

    function loadTopEmployees() {
        $.getJSON('/api/dashboard/top-employees', function(data) {
            $('#topEmployeesSkeleton').hide();
            $('#topEmployeesTableContainer').show();

            var tbody = $('#topEmployeesBody');
            tbody.empty();

            if (!data || data.length === 0) {
                tbody.append('<tr><td colspan="5" class="text-center text-muted py-3"><?php echo e(__("No evaluation data available.")); ?></td></tr>');
                return;
            }

            $.each(data.slice(0, 5), function(i, emp) {
                var rating = '';
                var score = parseFloat(emp.score) || 0;
                if (score >= 4.5) rating = '<span class="badge bg-success"><?php echo e(__("Excellent")); ?></span>';
                else if (score >= 3.5) rating = '<span class="badge bg-info"><?php echo e(__("Good")); ?></span>';
                else if (score >= 2.5) rating = '<span class="badge bg-warning text-dark"><?php echo e(__("Average")); ?></span>';
                else rating = '<span class="badge bg-danger"><?php echo e(__("Needs Improvement")); ?></span>';

                var initial = emp.name ? emp.name.charAt(0) : '?';
                var avatar = '<span class="rounded-circle me-2 d-inline-flex align-items-center justify-content-center bg-bpr-primary text-white" style="width:32px;height:32px;font-size:0.8rem;">' + initial + '</span>';

                tbody.append(
                    '<tr>' +
                        '<td>' + (i + 1) + '</td>' +
                        '<td>' + avatar + ' ' + (emp.name || 'N/A') + '</td>' +
                        '<td>' + (emp.department || 'N/A') + '</td>' +
                        '<td><strong>' + score.toFixed(2) + '</strong></td>' +
                        '<td>' + rating + '</td>' +
                    '</tr>'
                );
            });
        }).fail(function() {
            $('#topEmployeesSkeleton').hide();
            $('#topEmployeesTableContainer').show();
            $('#topEmployeesBody').html('<tr><td colspan="5" class="text-center text-muted py-3"><?php echo e(__("Could not load data.")); ?></td></tr>');
        });
    }

    function loadRecentActivity() {
        $.getJSON('/api/dashboard/activity', function(data) {
            $('#recentActivitySkeleton').hide();
            $('#recentActivity').show().empty();

            if (!data || data.length === 0) {
                $('#recentActivity').append('<div class="list-group-item text-center text-muted py-3"><?php echo e(__("No recent activity.")); ?></div>');
                return;
            }

            $.each(data.slice(0, 10), function(i, activity) {
                var icon = activity.icon || 'bi-circle';
                var color = activity.color || 'secondary';
                $('#recentActivity').append(
                    '<div class="list-group-item d-flex align-items-center gap-3 py-3">' +
                        '<span class="text-' + color + '"><i class="bi ' + icon + ' fs-5"></i></span>' +
                        '<div class="flex-grow-1">' +
                            '<div class="fw-semibold small">' + (activity.description || '') + '</div>' +
                            '<small class="text-muted">' + (activity.time || '') + '</small>' +
                        '</div>' +
                    '</div>'
                );
            });
        }).fail(function() {
            $('#recentActivitySkeleton').hide();
            $('#recentActivity').show().html('<div class="list-group-item text-center text-muted py-3"><?php echo e(__("Could not load activity.")); ?></div>');
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/dashboard/index.blade.php ENDPATH**/ ?>