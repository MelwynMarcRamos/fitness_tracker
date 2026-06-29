<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Invalid form submission.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $conn = getDbConnection();
        $stmt = $conn->prepare('SELECT id, full_name, username, email, password, role FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            if (($user['role'] ?? '') === 'admin') {
                redirect('admin/dashboard.php');
            }
            redirect('dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Sign In';
$showSidebar = false;
include __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <h2 style="margin-top:0;">Welcome Back</h2>
    <p style="color: var(--muted);">Sign in to continue your fitness journey.</p>
    <?php if (!empty($error)): ?><div class="card" style="margin-bottom:16px; color: var(--danger);"><?php echo e($error); ?></div><?php endif; ?>
    <form method="post">
        <?php echo csrfField(); ?>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group"><label><input type="checkbox" name="remember"> Remember me</label></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
    </form>
    <p style="margin-top: 14px; text-align:center;"><a class="auth-link" href="register.php">Create an account</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
