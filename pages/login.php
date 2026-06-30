<?php
// pages/login.php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['user_role'] ?? '';
    header('Location: ' . (in_array($role, ['admin','hod']) ? '../admin/dashboard.php' : '../index.php'));
    exit;
}

require_once '../config/db.php';

$errors = [];
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    // ── Server-side Validation ─────────────────────────────────
    if (!$email)    $errors['email']    = 'Email is required.';
    if (!$password) $errors['password'] = 'Password is required.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email']= $user['email'];

            // Redirect based on role
            if (in_array($user['role'], ['admin','hod','dean'])) {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../index.php');
            }
            exit;
        } else {
            $errors['general'] = 'Invalid email or password.';
        }
    }
}

$pageTitle  = 'Login — FUUAST';
$activePage = '';
$depth      = '../';

include '../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="auth-logo-circle">F</div>
            <div class="auth-title">Welcome Back</div>
            <div class="auth-sub">Sign in to your account</div>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">Account created! Please sign in.</div>
        <?php endif; ?>

        <form method="POST" action="" id="login-form" novalidate>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input class="form-input <?= isset($errors['email']) ? 'error' : '' ?>"
                       type="email" name="email"
                       value="<?= e($email) ?>"
                       placeholder="you@faculty.edu.pk"
                       required>
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input class="form-input <?= isset($errors['password']) ? 'error' : '' ?>"
                       type="password" name="password"
                       id="password"
                       placeholder="••••••••"
                       required>
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <div class="auth-footer">
            No account? <a href="register.php">Register here</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
