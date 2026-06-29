<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$pageTitle = 'Manage Users';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>User management</h2>
            <p>Control accounts, access roles, and moderation actions from one place.</p>
        </div>
    </div>
    <div class="card">
        <h3>Users</h3>
        <p style="color: var(--muted);">Admin controls for user management and moderation can live here.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
