<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Profile';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="grid grid-2">
    <div class="card">
        <h3>Profile Overview</h3>
        <p><strong><?php echo e($_SESSION['user']['full_name']); ?></strong></p>
        <p style="color: var(--muted);">Username: <?php echo e($_SESSION['user']['username']); ?></p>
        <p style="color: var(--muted);">Email: <?php echo e($_SESSION['user']['email']); ?></p>
    </div>
    <div class="card">
        <h3>Fitness Goals</h3>
        <div class="list">
            <div class="list-item"><span>Current Weight</span><span class="badge">82 kg</span></div>
            <div class="list-item"><span>Target Weight</span><span class="badge">78 kg</span></div>
            <div class="list-item"><span>Workout History</span><span class="badge">24 sessions</span></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
