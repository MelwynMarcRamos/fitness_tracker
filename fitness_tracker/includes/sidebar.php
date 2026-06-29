<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">💪</div>
        <div>
            <h2>FitPulse</h2>
            <p>Performance Hub</p>
        </div>
    </div>
    <nav class="nav-links">
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <a href="workouts.php" class="nav-link">Workouts</a>
        <a href="exercises.php" class="nav-link">Exercises</a>
        <a href="nutrition.php" class="nav-link">Nutrition</a>
        <a href="progress.php" class="nav-link">Progress</a>
        <a href="goals.php" class="nav-link">Goals</a>
        <a href="calendar.php" class="nav-link">Calendar</a>
        <a href="achievements.php" class="nav-link">Achievements</a>
        <a href="profile.php" class="nav-link">Profile</a>
        <?php if (isAdmin()): ?><a href="admin/dashboard.php" class="nav-link">Admin</a><?php endif; ?>
    </nav>
</aside>
