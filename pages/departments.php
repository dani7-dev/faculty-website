<?php
// pages/departments.php
session_start();
require_once '../config/db.php';

$pageTitle  = 'Departments — FUUAST';
$activePage = 'departments';
$depth      = '../';

$res = mysqli_query($conn, "SELECT * FROM departments ORDER BY name ASC");

include '../includes/header.php';
?>

<section class="section-white">
    <div class="section-title">Academic Departments</div>
    <div class="section-sub">Explore all departments and their programs</div>
    <div class="dept-grid">
        <?php
        $count = 0;
        while ($d = mysqli_fetch_assoc($res)):
            $count++;
        ?>
        <div class="dept-card">
            <div class="dept-icon"><?= e($d['icon']) ?></div>
            <div class="dept-name"><?= e($d['name']) ?></div>
            <div class="dept-meta"><?= (int)$d['faculty_count'] ?> faculty members</div>
            <span class="dept-badge"><?= e($d['programs']) ?></span>
        </div>
        <?php endwhile; ?>
        <?php if ($count === 0): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <div class="empty-icon">🏛️</div>
            <p>No departments found.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
