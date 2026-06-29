<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();
$pageTitle = 'Admin Settings';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>System settings</h2>
            <p>Adjust platform configuration and announce updates to your users.</p>
        </div>
    </div>
    <div class="card">
        <h3>Settings</h3>
        <p style="color: var(--muted);">System-wide configuration and announcements can be managed here.</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
