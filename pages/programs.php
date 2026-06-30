<?php
// pages/programs.php
session_start();
require_once '../config/db.php';

$pageTitle  = 'Programs — FUUAST';
$activePage = 'programs';
$depth      = '../';

$res = mysqli_query($conn, "SELECT * FROM departments ORDER BY name ASC");

include '../includes/header.php';
?>

<section class="section-white">
    <div class="section-title">Academic Programs</div>
    <div class="section-sub">Undergraduate and postgraduate programs offered at FUUAST</div>

    <div class="dept-grid">
        <?php while ($d = mysqli_fetch_assoc($res)):
            $prog_list = listItems(str_replace('·', ',', $d['programs']));
        ?>
        <div class="dept-card">
            <div class="dept-icon"><?= e($d['icon']) ?></div>
            <div class="dept-name"><?= e($d['name']) ?></div>
            <div class="dept-meta" style="margin-bottom:8px;"><?= (int)$d['faculty_count'] ?> faculty</div>
            <?php foreach ($prog_list as $p): ?>
                <span class="dept-badge" style="display:inline-block;margin-right:4px;margin-bottom:4px;">
                    <?= e(trim($p)) ?>
                </span>
            <?php endforeach; ?>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
