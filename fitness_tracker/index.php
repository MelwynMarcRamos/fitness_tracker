<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Fitness Tracker';
$showSidebar = false;
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="card">
        <p class="eyebrow">Premium wellness platform</p>
        <h2 style="font-size: 2rem; margin-top: 6px;">Train smarter, recover better, and stay consistent.</h2>
        <p style="color: var(--muted); line-height: 1.7;">A polished fitness tracker with dashboards, workout planning, nutrition logging, goal progress, and secure user accounts built with PHP and MySQL.</p>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top: 18px;">
            <a class="btn btn-primary" href="register.php">Create Account</a>
            <a class="btn btn-secondary" href="login.php">View Demo</a>
        </div>
    </div>
    <div class="card">
        <div class="grid">
            <div class="metric"><div><div class="label">Daily Steps</div><div class="value">8,420</div></div><span class="badge">+12%</span></div>
            <div class="metric"><div><div class="label">Calories Burned</div><div class="value">1,860</div></div><span class="badge">On Track</span></div>
            <div class="metric"><div><div class="label">Water Goal</div><div class="value">2.8L</div></div><span class="badge">93%</span></div>
            <div class="metric"><div><div class="label">Workouts</div><div class="value">4/5</div></div><span class="badge">Consistent</span></div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
