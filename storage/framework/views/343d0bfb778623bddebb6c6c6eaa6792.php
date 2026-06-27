<?php
    $title = $title ?? '';
    $value = $value ?? '0';
    $icon = $icon ?? 'bi-people';
    $color = $color ?? 'primary';
    $link = $link ?? null;
    $percentage = $percentage ?? null;
    $id = $id ?? '';
    $borderClass = 'border-left-' . $color;
    $bgClass = 'bg-soft-' . $color;
    $cardId = $id ?: 'kpi-' . \Illuminate\Support\Str::slug($title);
?>

<div class="card kpi-card <?php echo e($borderClass); ?>" id="<?php echo e($cardId); ?>">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <div class="kpi-icon <?php echo e($bgClass); ?>">
                <i class="bi <?php echo e($icon); ?>"></i>
            </div>
            <div class="flex-grow-1 min-width-0">
                <div class="kpi-label"><?php echo e($title); ?></div>
                <div class="kpi-value"><?php echo e($value); ?></div>
                <?php if($percentage !== null): ?>
                    <div class="kpi-percentage">
                        <?php if($percentage > 0): ?>
                            <span class="text-success">
                                <i class="bi bi-arrow-up"></i> <?php echo e($percentage); ?>%
                            </span>
                        <?php elseif($percentage < 0): ?>
                            <span class="text-danger">
                                <i class="bi bi-arrow-down"></i> <?php echo e(abs($percentage)); ?>%
                            </span>
                        <?php else: ?>
                            <span class="text-muted">
                                <i class="bi bi-dash"></i> 0%
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php if($link): ?>
            <a href="<?php echo e($link); ?>" class="stretched-link"></a>
        <?php endif; ?>
    </div>
</div><?php /**PATH C:\# Proyecto Final - BPR\bpr-system\resources\views/partials/kpi-card.blade.php ENDPATH**/ ?>