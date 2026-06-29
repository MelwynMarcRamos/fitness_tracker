<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireAuth();
$pageTitle = 'Workout Details';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h3>Workout Overview</h3>
    <p style="color: var(--muted);">Interactive timer, exercise list, and progress tracking can be added here.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
