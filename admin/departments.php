<?php
// admin/departments.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Departments — FUUAST Admin';
$adminPage = 'departments';

$errors  = [];
$success = '';

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name     = trim($_POST['name']          ?? '');
        $icon     = trim($_POST['icon']          ?? '🏫');
        $programs = trim($_POST['programs']      ?? '');
        $count    = (int)($_POST['faculty_count'] ?? 0);

        if (!$name) { $errors[] = 'Department name is required.'; }
        else {
            $ins = mysqli_prepare($conn, "INSERT INTO departments (name, icon, programs, faculty_count) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($ins, 'sssi', $name, $icon, $programs, $count);
            if (mysqli_stmt_execute($ins)) $success = 'Department added!';
            else $errors[] = 'Failed to add department.';
        }
    }

    if ($_POST['action'] === 'delete') {
        $did = (int)($_POST['dept_id'] ?? 0);
        if ($did > 0) {
            $del = mysqli_prepare($conn, "DELETE FROM departments WHERE id = ?");
            mysqli_stmt_bind_param($del, 'i', $did);
            mysqli_stmt_execute($del);
            $success = 'Department deleted.';
        }
    }
}

$res = mysqli_query($conn, "SELECT * FROM departments ORDER BY name");
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1>Departments</h1>
    <p>Manage academic departments.</p>
</div>

<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<!-- Add Form -->
<div class="panel" style="max-width:700px;margin-bottom:24px;">
    <div class="panel-head"><span class="panel-title">Add Department</span></div>
    <div style="padding:20px;">
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-ctrl">
                    <label>Department Name *</label>
                    <input type="text" name="name" placeholder="e.g. Computer Science" required>
                </div>
                <div class="form-ctrl">
                    <label>Icon (emoji)</label>
                    <input type="text" name="icon" value="🏫" maxlength="4">
                </div>
            </div>
            <div class="form-row">
                <div class="form-ctrl">
                    <label>Programs (e.g. BS · MS · PhD)</label>
                    <input type="text" name="programs" placeholder="BS · MS · PhD">
                </div>
                <div class="form-ctrl">
                    <label>Faculty Count</label>
                    <input type="number" name="faculty_count" value="0" min="0">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">➕ Add Department</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<div class="panel">
    <div class="panel-head"><span class="panel-title">All Departments</span></div>
    <table>
        <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Programs</th><th>Faculty</th><th>Action</th></tr></thead>
        <tbody>
        <?php $i = 1; while ($d = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td style="color:var(--muted)"><?= $i++ ?></td>
            <td style="font-size:20px"><?= e($d['icon']) ?></td>
            <td style="font-weight:600"><?= e($d['name']) ?></td>
            <td><?= e($d['programs']) ?></td>
            <td><?= (int)$d['faculty_count'] ?></td>
            <td>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action"  value="delete">
                    <input type="hidden" name="dept_id" value="<?= (int)$d['id'] ?>">
                    <button type="submit" class="act-btn act-del confirm-del"
                            data-name="<?= e($d['name']) ?>">🗑 Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
