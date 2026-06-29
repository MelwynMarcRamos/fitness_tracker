<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$pageTitle = 'Admin Reports';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>Reports</h2>
            <p>Review analytics and user performance reports from a single view.</p>
        </div>
    </div>
    <div class="card">
        <h3>Reports</h3>
        <p style="color: var(--muted);">Review analytics and user performance reports here.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
