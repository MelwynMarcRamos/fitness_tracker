<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$pageTitle = 'Manage Workouts';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>Workout management</h2>
            <p>Create, edit, and organize workout plans for the whole platform.</p>
        </div>
    </div>
    <div class="card">
        <h3>Workouts</h3>
        <p style="color: var(--muted);">Create and edit workout plans from this page.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
