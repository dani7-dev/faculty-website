<?php
// pages/teachers.php
session_start();
require_once '../config/db.php';

$pageTitle  = 'Faculty Members — FUUAST';
$activePage = 'teachers';
$depth      = '../';

// Fetch all departments for filter dropdown
$dept_res = mysqli_query($conn, "SELECT DISTINCT department FROM faculty ORDER BY department");

// Initial teachers load
$teachers_res = mysqli_query($conn, "SELECT * FROM faculty ORDER BY name ASC");

include '../includes/header.php';
?>

<section class="section-white">
    <div class="section-title">Faculty Members</div>
    <div class="section-sub">Click on any teacher to view their full portfolio</div>

    <!-- Search & Filter Bar -->
    <div class="search-bar-wrap">
        <input type="text"
               id="teacher-search"
               class="search-input"
               placeholder="🔍  Search by name, department, or designation…">

        <select id="dept-filter" class="dept-filter">
            <option value="">All Departments</option>
            <?php while ($d = mysqli_fetch_assoc($dept_res)): ?>
                <option value="<?= e($d['department']) ?>"><?= e($d['department']) ?></option>
            <?php endwhile; ?>
        </select>

        <span id="search-results-count" style="font-size:12px;color:var(--muted);"></span>
    </div>

    <!-- Teacher Grid (initially populated server-side, replaced by AJAX) -->
    <div class="teacher-grid" id="teacher-results">
        <?php
        $count = 0;
        while ($t = mysqli_fetch_assoc($teachers_res)):
            $count++;
        ?>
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

        <?php if ($count === 0): ?>
        <div class="empty-state" style="grid-column:1/-1;">
            <div class="empty-icon">👨‍🏫</div>
            <p>No faculty members found. <a href="../admin/add_faculty.php" style="color:var(--accent);">Add one?</a></p>
        </div>
        <?php endif; ?>
    </div>

    <script>
    // Update count on page load
    document.getElementById('search-results-count').textContent = '<?= $count ?> teacher(s) found';
    </script>
</section>

<?php include '../includes/footer.php'; ?>
