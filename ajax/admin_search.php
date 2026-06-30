<?php
// ajax/admin_search.php — AJAX search for admin faculty table
session_start();
require_once '../config/db.php';

// Only allow logged-in admins
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin','hod','dean'])) {
    http_response_code(403);
    exit('Unauthorized');
}

$q    = trim($_GET['q'] ?? '');
$wild = '%' . $q . '%';

$stmt = mysqli_prepare($conn,
    "SELECT * FROM faculty
     WHERE name LIKE ? OR department LIKE ? OR designation LIKE ?
     ORDER BY name ASC LIMIT 50");
mysqli_stmt_bind_param($stmt, 'sss', $wild, $wild, $wild);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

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
            <div style="font-weight:600;font-size:13px;"><?= e($f['name']) ?></div>
        </div>
    </td>
    <td><?= e($f['department']) ?></td>
    <td><?= e($f['designation']) ?></td>
    <td>
        <div class="actions-cell">
            <a href="../pages/portfolio.php?id=<?= (int)$f['id'] ?>" class="act-btn act-view">👁 View</a>
            <a href="../admin/edit_faculty.php?id=<?= (int)$f['id'] ?>" class="act-btn act-edit">✏️ Edit</a>
            <a href="../admin/delete_faculty.php?id=<?= (int)$f['id'] ?>"
               class="act-btn act-del confirm-del"
               data-name="<?= e($f['name']) ?>">🗑 Delete</a>
        </div>
    </td>
</tr>
<?php endwhile; ?>
