<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Goals';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
$goals = [
    ['title' => 'Lose 5kg', 'progress' => 78],
    ['title' => 'Workout 5 Days', 'progress' => 84],
    ['title' => 'Drink 3L Water', 'progress' => 91],
    ['title' => '10K Steps Daily', 'progress' => 83]
];
?>
<div class="grid grid-2">
    <?php foreach ($goals as $goal): ?>
        <div class="card">
            <h3><?php echo e($goal['title']); ?></h3>
            <p style="color: var(--muted);">Completion: <?php echo e($goal['progress']); ?>%</p>
            <div style="height:10px; border-radius:999px; background: rgba(148,163,184,0.2); overflow:hidden;">
                <div style="width:<?php echo e($goal['progress']); ?>%; height:100%; background: linear-gradient(120deg, var(--primary), var(--accent));"></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
