<?php
// admin/faculty.php — Full faculty management list
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Teachers — FUUAST Admin';
$adminPage = 'faculty';

$res = mysqli_query($conn, "SELECT * FROM faculty ORDER BY name ASC");

include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1>Faculty Management</h1>
    <p>Add, edit, or remove faculty members.</p>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Teacher deleted successfully.</div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <span class="panel-title">All Teachers</span>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="text" id="admin-search" class="admin-search" placeholder="🔍 Search…">
            <a href="add_faculty.php" class="btn-add">➕ Add Teacher</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Teacher</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="faculty-table-body">
        <?php
        $i = 1;
        while ($f = mysqli_fetch_assoc($res)):
        ?>
        <tr>
            <td style="color:var(--muted);font-size:12px;"><?= $i++ ?></td>
            <td>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:50%;background:<?= e($f['avatar_color']) ?>;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:13px;font-weight:700;flex-shrink:0;">
                        <?= e($f['avatar_initials'] ?: getInitials($f['name'])) ?>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:13px;"><?= e($f['name']) ?></div>
                        <div style="font-size:11px;color:var(--muted);">Added <?= date('M j, Y', strtotime($f['created_at'])) ?></div>
                    </div>
                </div>
            </td>
            <td><?= e($f['department']) ?></td>
            <td><?= e($f['designation']) ?></td>
            <td>
                <div class="actions-cell">
                    <a href="../pages/portfolio.php?id=<?= (int)$f['id'] ?>" class="act-btn act-view" target="_blank">👁 View</a>
                    <a href="edit_faculty.php?id=<?= (int)$f['id'] ?>"       class="act-btn act-edit">✏️ Edit</a>
                    <a href="delete_faculty.php?id=<?= (int)$f['id'] ?>"
                       class="act-btn act-del confirm-del"
                       data-name="<?= e($f['name']) ?>">🗑 Delete</a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <?php if ($i === 1): ?>
    <div class="empty-state">
        <div class="empty-icon">👨‍🏫</div>
        <p>No teachers yet. <a href="add_faculty.php" style="color:var(--accent);">Add the first one!</a></p>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin_footer.php'; ?>
