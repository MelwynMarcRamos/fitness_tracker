<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Calendar';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h3>Monthly Calendar</h3>
    <p style="color: var(--muted);">Planned workouts, nutrition blocks, and reminders appear here in a clean calendar view.</p>
    <div class="grid grid-4">
        <?php for ($i = 1; $i <= 12; $i++): ?><div class="card" style="padding: 12px;"><strong>Day <?php echo e($i); ?></strong><div class="label">Workout / Meal</div></div><?php endfor; ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
