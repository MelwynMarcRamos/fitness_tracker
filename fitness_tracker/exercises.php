<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Exercise Library';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
$exercises = getExercises();
?>
<div class="grid grid-2">
    <?php foreach ($exercises as $exercise): ?>
        <div class="card">
            <p class="eyebrow"><?php echo e($exercise['muscle']); ?></p>
            <h3><?php echo e($exercise['name']); ?></h3>
            <p style="color: var(--muted);"><?php echo e($exercise['description']); ?></p>
            <div class="grid grid-2" style="margin-top: 12px;">
                <div><div class="label">Difficulty</div><div class="value"><?php echo e($exercise['difficulty']); ?></div></div>
                <div><div class="label">Duration</div><div class="value"><?php echo e($exercise['duration']); ?> min</div></div>
                <div><div class="label">Equipment</div><div class="value"><?php echo e($exercise['equipment']); ?></div></div>
                <div><div class="label">Calories</div><div class="value"><?php echo e($exercise['calories']); ?></div></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
