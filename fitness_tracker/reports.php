<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireAuth();
$pageTitle = 'Reports';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="grid grid-2">
    <div class="card"><h3>Workout Report</h3><p style="color: var(--muted);">Weekly training performance summary.</p></div>
    <div class="card"><h3>Nutrition Report</h3><p style="color: var(--muted);">Meals and macro breakdown.</p></div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
