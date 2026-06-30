<?php
// pages/register.php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

require_once '../config/db.php';

$errors = [];
$data   = ['name' => '', 'email' => '', 'role' => 'student'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']     = trim($_POST['name']     ?? '');
    $data['email']    = trim($_POST['email']    ?? '');
    $data['role']     = trim($_POST['role']     ?? 'student');
    $password         = trim($_POST['password'] ?? '');
    $confirm          = trim($_POST['confirm']  ?? '');

    // ── Validation ─────────────────────────────────────────────
    if (!$data['name'])                       $errors['name']     = 'Full name is required.';
    if (!$data['email'])                      $errors['email']    = 'Email is required.';
    elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
                                              $errors['email']    = 'Enter a valid email address.';
    if (!$password)                           $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 6)            $errors['password'] = 'Password must be at least 6 characters.';
    if ($password && $password !== $confirm)  $errors['confirm']  = 'Passwords do not match.';

    $allowed_roles = ['teacher','student','hod','dean'];
    if (!in_array($data['role'], $allowed_roles)) $data['role'] = 'student';

    // Check duplicate email
    if (empty($errors['email'])) {
        $chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($chk, 's', $data['email']);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $errors['email'] = 'This email is already registered.';
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $ins    = mysqli_prepare($conn,
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, 'ssss', $data['name'], $data['email'], $hashed, $data['role']);

        if (mysqli_stmt_execute($ins)) {
            header('Location: login.php?registered=1');
            exit;
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }
    }
}

$pageTitle  = 'Register — FUUAST';
$activePage = '';
$depth      = '../';

include '../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="auth-logo-circle" style="background:var(--accent);">+</div>
            <div class="auth-title">Create Account</div>
            <div class="auth-sub">Join the faculty portal</div>
        </div>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input class="form-input <?= isset($errors['name']) ? 'error' : '' ?>"
                       type="text" name="name"
                       value="<?= e($data['name']) ?>"
                       placeholder="Dr. / Mr. / Ms. Your Name"
                       required>
                <?php if (isset($errors['name'])): ?>
                    <span class="field-error"><?= e($errors['name']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-input <?= isset($errors['email']) ? 'error' : '' ?>"
                       type="email" name="email"
                       value="<?= e($data['email']) ?>"
                       placeholder="you@faculty.edu.pk"
                       required>
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input class="form-input <?= isset($errors['password']) ? 'error' : '' ?>"
                       type="password" name="password" id="password"
                       placeholder="Min. 6 characters"
                       required>
                <span id="pwd-strength" style="font-size:11px;font-weight:500;margin-top:3px;display:block;"></span>
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input class="form-input <?= isset($errors['confirm']) ? 'error' : '' ?>"
                       type="password" name="confirm"
                       placeholder="Re-enter password"
                       required>
                <?php if (isset($errors['confirm'])): ?>
                    <span class="field-error"><?= e($errors['confirm']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Register As</label>
                <select class="form-select" name="role">
                    <?php foreach (['student'=>'Student','teacher'=>'Teacher','hod'=>'Head of Department','dean'=>'Dean'] as $val => $label): ?>
                        <option value="<?= $val ?>" <?= $data['role'] === $val ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit" style="background:var(--accent);">Create Account</button>
        </form>

        <div class="auth-footer">
            Already have one? <a href="login.php">Sign in</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
