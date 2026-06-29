<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Invalid form submission.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $gender = trim($_POST['gender'] ?? '');
        $age = (int)($_POST['age'] ?? 0);
        $height = (float)($_POST['height'] ?? 0);
        $weight = (float)($_POST['weight'] ?? 0);
        $goal = trim($_POST['goal'] ?? '');

        if ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $conn = getDbConnection();
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
            $stmt->bind_param('ss', $email, $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = 'An account with that email or username already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $insert = $conn->prepare('INSERT INTO users (full_name, username, email, password, gender, age, height, weight, goal, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $role = 'user';
                $insert->bind_param('sssssiidds', $fullName, $username, $email, $hash, $gender, $age, $height, $weight, $goal, $role);
                if ($insert->execute()) {
                    $userId = $insert->insert_id;
                    $conn->query("INSERT INTO profiles (user_id) VALUES ($userId)");
                    $conn->query("INSERT INTO goals (user_id, title, target_value, current_value, unit) VALUES ($userId, 'Daily Steps', 10000, 0, 'steps')");
                    $conn->query("INSERT INTO notifications (user_id, title, message) VALUES ($userId, 'Welcome', 'Your fitness journey starts now.')");
                    $conn->close();
                    redirect('login.php');
                } else {
                    $error = 'Unable to create your account.';
                }
            }
            $stmt->close();
            $conn->close();
        }
    }
}

$pageTitle = 'Create Account';
$showSidebar = false;
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <h2 style="margin-top:0;">Join FitPulse</h2>
    <p style="color: var(--muted);">Create an account to begin training, tracking, and improving your health.</p>
    <?php if (!empty($error)): ?><div class="card" style="margin-bottom:16px; color: var(--danger);"><?php echo e($error); ?></div><?php endif; ?>
    <form method="post">
        <?php echo csrfField(); ?>
        <div class="form-group"><label>Full Name</label><input name="full_name" required></div>
        <div class="form-group"><label>Username</label><input name="username" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group"><label>Confirm Password</label><input type="password" name="confirm_password" required></div>
        <div class="grid grid-2">
            <div class="form-group"><label>Gender</label><select name="gender"><option>Male</option><option>Female</option><option>Other</option></select></div>
            <div class="form-group"><label>Age</label><input type="number" name="age" min="12" max="100"></div>
            <div class="form-group"><label>Height (cm)</label><input type="number" step="0.01" name="height"></div>
            <div class="form-group"><label>Weight (kg)</label><input type="number" step="0.01" name="weight"></div>
        </div>
        <div class="form-group"><label>Fitness Goal</label><select name="goal"><option>Lose Weight</option><option>Gain Muscle</option><option>Stay Fit</option><option>Improve Endurance</option></select></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
    </form>
    <p style="margin-top: 14px; text-align:center;"><a class="auth-link" href="login.php">Already have an account? Sign in</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
