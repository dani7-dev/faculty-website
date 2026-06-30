<?php
// pages/portfolio.php
session_start();
require_once '../config/db.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: teachers.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM faculty WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$t   = mysqli_fetch_assoc($res);

if (!$t) {
    header('Location: teachers.php');
    exit;
}

$pageTitle  = e($t['name']) . ' — Portfolio';
$activePage = 'teachers';
$depth      = '../';

$skills       = listItems($t['skills']);
$education    = listItems($t['education']);
$courses      = listItems($t['courses']);
$publications = listItems($t['publications'] ?? '');

include '../includes/header.php';
?>

<!-- ═══════════════════════════ PORTFOLIO HERO ═══════════════════════════ -->
<div class="portfolio-hero">
    <div class="portfolio-avatar" style="background:<?= e($t['avatar_color']) ?>">
        <?= e($t['avatar_initials'] ?: getInitials($t['name'])) ?>
    </div>
    <div>
        <div class="portfolio-name"><?= e($t['name']) ?></div>
        <div class="portfolio-title">
            <?= e($t['designation']) ?> &middot; <?= e($t['department']) ?> Department
        </div>
        <?php if ($skills): ?>
        <div class="portfolio-tags">
            <?php foreach (array_slice($skills, 0, 5) as $skill): ?>
                <span class="p-tag"><?= e($skill) ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ═══════════════════════════ PORTFOLIO BODY ═══════════════════════════ -->
<div class="portfolio-body">
    <div class="p-grid">

        <!-- Education -->
        <div class="p-card">
            <div class="p-card-title">
                <span class="icon">🎓</span> Education
            </div>
            <?php if ($education): ?>
                <?php foreach ($education as $item): ?>
                    <div class="p-item"><?= e($item) ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-item" style="color:var(--muted);">Not provided</div>
            <?php endif; ?>
        </div>

        <!-- Courses -->
        <div class="p-card">
            <div class="p-card-title">
                <span class="icon">📚</span> Courses
            </div>
            <?php if ($courses): ?>
                <?php foreach ($courses as $item): ?>
                    <div class="p-item"><?= e($item) ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-item" style="color:var(--muted);">Not provided</div>
            <?php endif; ?>
        </div>

        <!-- Publications -->
        <div class="p-card">
            <div class="p-card-title">
                <span class="icon">📄</span> Publications
            </div>
            <?php if ($publications): ?>
                <?php foreach ($publications as $item): ?>
                    <div class="p-item"><?= e($item) ?></div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-item" style="color:var(--muted);">No publications listed</div>
            <?php endif; ?>
        </div>

    </div>

    <!-- All Skills -->
    <?php if ($skills): ?>
    <div style="margin-top:20px;">
        <div style="font-size:12px;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;">
            🔧 All Skills
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <?php foreach ($skills as $skill): ?>
                <span class="p-tag"><?= e($skill) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Back button -->
    <div style="margin-top:28px;">
        <a href="teachers.php" class="btn-cancel">← Back to Teachers</a>
        <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin','hod'])): ?>
        <a href="../admin/edit_faculty.php?id=<?= (int)$t['id'] ?>" class="btn-primary" style="margin-left:10px;text-decoration:none;">
            ✏️ Edit Profile
        </a>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
