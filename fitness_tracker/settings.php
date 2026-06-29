<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireAuth();
$pageTitle = 'Settings';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h3>Preferences</h3>
    <p style="color: var(--muted);">Theme, reminders, and privacy controls can be managed here.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
