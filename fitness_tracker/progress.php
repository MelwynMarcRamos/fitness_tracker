<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireAuth();
$pageTitle = 'Progress';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<div class="grid grid-2">
    <div class="card">
        <h3>Progress Tracking</h3>
        <div class="list">
            <div class="list-item"><span>Weight</span><span class="badge">-3.2 kg</span></div>
            <div class="list-item"><span>BMI</span><span class="badge">24.4</span></div>
            <div class="list-item"><span>Body Fat</span><span class="badge">14.8%</span></div>
            <div class="list-item"><span>Muscle Mass</span><span class="badge">+1.1 kg</span></div>
        </div>
    </div>
    <div class="card">
        <h3>Goal Completion</h3>
        <div class="list">
            <div class="list-item"><span>Workout Consistency</span><span class="badge">92%</span></div>
            <div class="list-item"><span>Water Goal</span><span class="badge">88%</span></div>
            <div class="list-item"><span>Step Goal</span><span class="badge">81%</span></div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
