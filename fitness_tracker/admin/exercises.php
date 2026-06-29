<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$pageTitle = 'Manage Exercises';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>Exercise library</h2>
            <p>Manage the exercise catalog and keep training options up to date.</p>
        </div>
    </div>
    <div class="card">
        <h3>Exercises</h3>
        <p style="color: var(--muted);">Manage the exercise library from this page.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
