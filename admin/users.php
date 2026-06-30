<?php
// admin/users.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Users — FUUAST Admin';
$adminPage = 'users';

$success = '';

// Handle delete
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid !== (int)$_SESSION['user_id']) {
        $del = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($del, 'i', $uid);
        mysqli_stmt_execute($del);
        $success = 'User deleted.';
    }
}

$res = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");

include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1>Registered Users</h1>
    <p>View and manage all registered portal users.</p>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <span class="panel-title">All Users</span>
        <a href="../pages/register.php" class="btn-add" target="_blank">➕ Register User</a>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php $i = 1; while ($u = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td style="color:var(--muted)"><?= $i++ ?></td>
            <td style="font-weight:500"><?= e($u['name']) ?></td>
            <td style="color:var(--muted)"><?= e($u['email']) ?></td>
            <td>
                <?php
                $badge_map = [
                    'admin'   => 'badge-admin',
                    'dean'    => 'badge-dean',
                    'hod'     => 'badge-hod',
                    'teacher' => 'badge-teacher',
                    'student' => 'badge-student',
                ];
                $bc = $badge_map[$u['role']] ?? 'badge-student';
                ?>
                <span class="badge <?= $bc ?>"><?= ucfirst(e($u['role'])) ?></span>
            </td>
            <td style="color:var(--muted);font-size:12px;"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
            <td>
                <?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                <a href="?delete=<?= (int)$u['id'] ?>"
                   class="act-btn act-del confirm-del"
                   data-name="<?= e($u['name']) ?>">🗑 Delete</a>
                <?php else: ?>
                <span style="font-size:11px;color:var(--muted);">You</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
