<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();
$pageTitle = 'Admin Dashboard';
$showSidebar = true;
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel">
    <div class="admin-hero">
        <div>
            <h2>Administration overview</h2>
            <p>Monitor key activity and manage the fitness platform from one place.</p>
        </div>
        <div class="admin-actions">
            <a href="users.php" class="btn btn-primary">Manage users</a>
            <a href="workouts.php" class="btn btn-secondary">Manage workouts</a>
        </div>
    </div>
    <div class="grid grid-3">
        <div class="card admin-stat-card">
            <h3>Users</h3>
            <p class="value">1</p>
            <p class="label">Active account</p>
        </div>
        <div class="card admin-stat-card">
            <h3>Workouts</h3>
            <p class="value">5</p>
            <p class="label">Plan templates</p>
        </div>
        <div class="card admin-stat-card">
            <h3>Exercises</h3>
            <p class="value">10</p>
            <p class="label">Library items</p>
        </div>
    </div>
    <div class="card">
        <h3>Latest admin tasks</h3>
        <div class="admin-list">
            <div class="admin-list-item">
                <div>
                    <strong>Review new users</strong>
                    <span>Check recent registrations and account activity.</span>
                </div>
                <span class="badge">Pending</span>
            </div>
            <div class="admin-list-item">
                <div>
                    <strong>Update workout library</strong>
                    <span>Keep plans and exercise options current.</span>
                </div>
                <span class="badge">Ready</span>
            </div>
            <div class="admin-list-item">
                <div>
                    <strong>Monitor reports</strong>
                    <span>Review platform usage and trends.</span>
                </div>
                <span class="badge">Live</span>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
