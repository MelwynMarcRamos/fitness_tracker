<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';

requireAuth();

$conn = getDbConnection();
$userId = $_SESSION['user']['id'];
$summary = $conn->query("SELECT (SELECT SUM(calories) FROM nutrition_logs WHERE user_id = $userId) AS calories_consumed, (SELECT SUM(calories) FROM workout_history WHERE user_id = $userId) AS calories_burned, (SELECT SUM(amount) FROM water_logs WHERE user_id = $userId) AS water_intake, (SELECT weight FROM weight_logs WHERE user_id = $userId ORDER BY logged_at DESC LIMIT 1) AS current_weight");
$stats = $summary->fetch_assoc();
$goals = $conn->query("SELECT * FROM goals WHERE user_id = $userId ORDER BY id DESC LIMIT 3");
$workouts = $conn->query("SELECT * FROM workout_history WHERE user_id = $userId ORDER BY completed_at DESC LIMIT 5");
$notifications = $conn->query("SELECT * FROM notifications WHERE user_id = $userId ORDER BY created_at DESC LIMIT 4");
$achievements = $conn->query("SELECT * FROM achievements WHERE user_id = $userId ORDER BY earned_at DESC LIMIT 4");
$conn->close();

$pageTitle = 'Dashboard';
$showSidebar = true;
include __DIR__ . '/includes/header.php';
?>
<section class="grid grid-4">
    <div class="card metric"><div><div class="label">Calories Consumed</div><div class="value"><?php echo e($stats['calories_consumed'] ?? 0); ?></div></div><span class="badge">Today</span></div>
    <div class="card metric"><div><div class="label">Calories Burned</div><div class="value"><?php echo e($stats['calories_burned'] ?? 0); ?></div></div><span class="badge">Active</span></div>
    <div class="card metric"><div><div class="label">Water Intake</div><div class="value"><?php echo e($stats['water_intake'] ?? 0); ?> ml</div></div><span class="badge">Hydrated</span></div>
    <div class="card metric"><div><div class="label">Current Weight</div><div class="value"><?php echo e($stats['current_weight'] ?? 0); ?> kg</div></div><span class="badge">Stable</span></div>
</section>
<section class="hero" style="margin-top: 18px;">
    <div class="card">
        <p class="eyebrow">Welcome back</p>
        <h2 style="margin-top: 6px;"><?php echo e($_SESSION['user']['full_name']); ?></h2>
        <p style="color: var(--muted); line-height: 1.7;">You are off to a strong start. Keep building momentum with today’s workouts, meals, and hydration goals.</p>
        <div class="grid grid-2" style="margin-top: 16px;">
            <div class="card" style="padding: 14px;"><div class="label">Workout Streak</div><div class="value">7 Days</div></div>
            <div class="card" style="padding: 14px;"><div class="label">Goal Progress</div><div class="value">84%</div></div>
        </div>
    </div>
    <div class="card">
        <h3>Today's Focus</h3>
        <div class="list">
            <div class="list-item"><span>Strength Session</span><span class="badge">45 min</span></div>
            <div class="list-item"><span>Protein-rich lunch</span><span class="badge">560 kcal</span></div>
            <div class="list-item"><span>2.5L water target</span><span class="badge">In progress</span></div>
        </div>
    </div>
</section>
<section class="grid grid-2" style="margin-top: 18px;">
    <div class="card">
        <h3>Goals</h3>
        <div class="list">
            <?php while ($goal = $goals->fetch_assoc()): ?>
                <div class="list-item"><span><?php echo e($goal['title']); ?></span><span class="badge"><?php echo e($goal['current_value']); ?>/<?php echo e($goal['target_value']); ?></span></div>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="card">
        <h3>Recent Activity</h3>
        <div class="list">
            <?php while ($entry = $workouts->fetch_assoc()): ?>
                <div class="list-item"><span>Workout completed</span><span class="badge"><?php echo e($entry['duration']); ?> min</span></div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<section class="grid grid-2" style="margin-top: 18px;">
    <div class="card">
        <h3>Notifications</h3>
        <div class="list">
            <?php while ($note = $notifications->fetch_assoc()): ?>
                <div class="list-item"><span><?php echo e($note['title']); ?></span><span class="badge">New</span></div>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="card">
        <h3>Achievements</h3>
        <div class="list">
            <?php while ($achievement = $achievements->fetch_assoc()): ?>
                <div class="list-item"><span><?php echo e($achievement['name']); ?></span><span class="badge">Unlocked</span></div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
