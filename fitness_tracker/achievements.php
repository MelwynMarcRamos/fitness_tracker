<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Achievements';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
$badges = getAchievements();
?>
<div class="grid grid-2">
    <?php foreach ($badges as $badge): ?>
        <div class="card">
            <h3><?php echo e($badge['name']); ?></h3>
            <p style="color: var(--muted);"><?php echo e($badge['description']); ?></p>
            <span class="badge">Unlocked</span>
        </div>
    <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
