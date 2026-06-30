<?php
// admin/facilities.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Facilities — FUUAST Admin';
$adminPage = 'facilities';

$success = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act  = $_POST['action'] ?? '';
    if ($act === 'add') {
        $name = trim($_POST['name']        ?? '');
        $icon = trim($_POST['icon']        ?? '🏛️');
        $desc = trim($_POST['description'] ?? '');
        if (!$name) { $errors[] = 'Facility name is required.'; }
        else {
            $ins = mysqli_prepare($conn, "INSERT INTO facilities (name, icon, description) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, 'sss', $name, $icon, $desc);
            mysqli_stmt_execute($ins) ? $success = 'Facility added!' : $errors[] = 'Failed.';
        }
    }
    if ($act === 'delete') {
        $fid = (int)($_POST['fac_id'] ?? 0);
        $del = mysqli_prepare($conn, "DELETE FROM facilities WHERE id = ?");
        mysqli_stmt_bind_param($del, 'i', $fid);
        mysqli_stmt_execute($del);
        $success = 'Facility deleted.';
    }
}

$res = mysqli_query($conn, "SELECT * FROM facilities ORDER BY name");
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1>Facilities</h1>
    <p>Manage labs, library, and other facilities.</p>
</div>

<?php foreach ($errors as $e_): ?><div class="alert alert-error"><?= e($e_) ?></div><?php endforeach; ?>
<?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>

<!-- Add Form -->
<div class="panel" style="max-width:700px;margin-bottom:24px;">
    <div class="panel-head"><span class="panel-title">Add Facility</span></div>
    <div style="padding:20px;">
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-ctrl">
                    <label>Name *</label>
                    <input type="text" name="name" placeholder="e.g. Computer Lab A" required>
                </div>
                <div class="form-ctrl">
                    <label>Icon (emoji)</label>
                    <input type="text" name="icon" value="🏛️" maxlength="4">
                </div>
            </div>
            <div class="form-row full">
                <div class="form-ctrl">
                    <label>Description</label>
                    <input type="text" name="description" placeholder="50 workstations · Intel Core i7 · Windows 11">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-save">➕ Add Facility</button>
            </div>
        </form>
    </div>
</div>

<!-- List -->
<div class="panel">
    <div class="panel-head"><span class="panel-title">All Facilities</span></div>
    <table>
        <thead><tr><th>#</th><th>Icon</th><th>Name</th><th>Description</th><th>Action</th></tr></thead>
        <tbody>
        <?php $i = 1; while ($f = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td style="color:var(--muted)"><?= $i++ ?></td>
            <td style="font-size:20px"><?= e($f['icon']) ?></td>
            <td style="font-weight:600"><?= e($f['name']) ?></td>
            <td style="font-size:12px;color:var(--muted)"><?= e($f['description']) ?></td>
            <td>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="fac_id" value="<?= (int)$f['id'] ?>">
                    <button type="submit" class="act-btn act-del confirm-del"
                            data-name="<?= e($f['name']) ?>">🗑 Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
