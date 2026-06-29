<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Workouts';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
$plans = getWorkoutPlans();
?>
<div class="grid grid-2">
    <?php foreach ($plans as $plan): ?>
        <div class="card">
            <p class="eyebrow"><?php echo e($plan['type']); ?></p>
            <h3><?php echo e($plan['name']); ?></h3>
            <p style="color: var(--muted);"><?php echo e($plan['description']); ?></p>
            <div class="grid grid-2" style="margin-top: 12px;">
                <div><div class="label">Difficulty</div><div class="value"><?php echo e($plan['difficulty']); ?></div></div>
                <div><div class="label">Duration</div><div class="value"><?php echo e($plan['duration']); ?> min</div></div>
                <div><div class="label">Calories</div><div class="value"><?php echo e($plan['calories']); ?></div></div>
                <div><div class="label">Equipment</div><div class="value">Bodyweight</div></div>
            </div>
            <div style="margin-top: 14px; display:flex; gap:10px; flex-wrap:wrap;"><a class="btn btn-primary" href="#">Start</a><a class="btn btn-secondary" href="#">Save</a></div>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
