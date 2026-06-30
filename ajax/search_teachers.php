<?php
// ajax/search_teachers.php — AJAX endpoint for teacher search
header('Content-Type: application/json');
require_once '../config/db.php';

$q    = trim($_GET['q']   ?? '');
$dept = trim($_GET['dept'] ?? '');

$sql  = "SELECT * FROM faculty WHERE 1=1";
$params = [];
$types  = '';

if ($q !== '') {
    $sql    .= " AND (name LIKE ? OR department LIKE ? OR designation LIKE ? OR skills LIKE ?)";
    $wild    = '%' . $q . '%';
    $params  = array_merge($params, [$wild, $wild, $wild, $wild]);
    $types  .= 'ssss';
}

if ($dept !== '') {
    $sql   .= " AND department = ?";
    $params[] = $dept;
    $types   .= 's';
}

$sql .= " ORDER BY name ASC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$res   = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($res);

ob_start();

if ($count === 0): ?>
<div class="empty-state" style="grid-column:1/-1;">
    <div class="empty-icon">🔍</div>
    <p>No teachers found matching your search.</p>
</div>
<?php else: ?>
    <?php while ($t = mysqli_fetch_assoc($res)): ?>
    <div class="teacher-card">
        <div class="teacher-photo" style="background:<?= e($t['avatar_color']) ?>">
            <?= e($t['avatar_initials'] ?: getInitials($t['name'])) ?>
        </div>
        <div class="teacher-info">
            <div class="teacher-name"><?= e($t['name']) ?></div>
            <div class="teacher-dept"><?= e($t['department']) ?></div>
            <div style="font-size:11px;color:var(--muted);margin-top:2px;"><?= e($t['designation']) ?></div>
            <a href="portfolio.php?id=<?= (int)$t['id'] ?>" class="teacher-link">View Portfolio →</a>
        </div>
    </div>
    <?php endwhile; ?>
<?php endif;

$html = ob_get_clean();
echo json_encode(['html' => $html, 'count' => $count]);
?>
