<?php
// pages/facilities.php
session_start();
require_once '../config/db.php';

$pageTitle  = 'Facilities — FUUAST';
$activePage = 'facilities';
$depth      = '../';

$res = mysqli_query($conn, "SELECT * FROM facilities ORDER BY name ASC");

include '../includes/header.php';
?>

<section class="section-white">
    <div class="section-title">Facilities</div>
    <div class="section-sub">Labs, Library &amp; more</div>
    <div class="facility-grid">
        <?php while ($f = mysqli_fetch_assoc($res)): ?>
        <div class="facility-card">
            <div class="facility-icon"><?= e($f['icon']) ?></div>
            <div>
                <div class="facility-name"><?= e($f['name']) ?></div>
                <div class="facility-desc"><?= e($f['description']) ?></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
