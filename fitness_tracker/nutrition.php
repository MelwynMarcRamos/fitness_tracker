<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Nutrition';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
$meals = getMeals();
?>
<div class="grid grid-2">
    <div class="card">
        <h3>Daily Nutrition</h3>
        <div class="list">
            <?php foreach ($meals as $meal): ?>
                <div class="list-item"><span><?php echo e($meal['name']); ?></span><span class="badge"><?php echo e($meal['calories']); ?> kcal</span></div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card">
        <h3>Macro Snapshot</h3>
        <div class="list">
            <div class="list-item"><span>Protein</span><span class="badge">128g</span></div>
            <div class="list-item"><span>Carbs</span><span class="badge">145g</span></div>
            <div class="list-item"><span>Fat</span><span class="badge">52g</span></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
