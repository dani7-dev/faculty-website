<?php
// index.php — Homepage
session_start();
require_once 'config/db.php';

$pageTitle  = 'FUUAST Faculty Management System';
$activePage = 'home';
$depth      = '';

// ── Dynamic Statistics ──────────────────────────────────────────
$stat_depts    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM departments"))['c'] ?? 0;
$stat_faculty  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM faculty"))['c']     ?? 0;
$stat_programs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(faculty_count) AS c FROM departments"))['c'] ?? 0;
$stat_fac      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM facilities"))['c']  ?? 0;

// ── Departments (first 6) ───────────────────────────────────────
$depts_res = mysqli_query($conn, "SELECT * FROM departments ORDER BY id ASC LIMIT 6");

// ── Featured Teachers (first 4) ─────────────────────────────────
$teachers_res = mysqli_query($conn, "SELECT * FROM faculty ORDER BY id ASC LIMIT 4");

include 'includes/header.php';
?>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<section class="hero">
    <p class="hero-eyebrow">Welcome to Faculty Portal</p>
    <h1>Excellence in <em>Leadership</em><br>&amp; Innovation</h1>
    <p>Explore departments, faculty profiles, facilities, and academic programs all in one place.</p>
    <div class="hero-btns">
        <a href="pages/departments.php" class="btn-primary">Explore Departments</a>
        <a href="pages/teachers.php"    class="btn-outline">View Teachers</a>
    </div>
</section>

<!-- ═══════════════════════════ STATS ═══════════════════════════ -->
<div class="stats-bar">
    <div class="stat-item">
        <div class="stat-num"><?= (int)$stat_depts ?></div>
        <div class="stat-label">Departments</div>
    </div>
    <div class="stat-item">
        <div class="stat-num"><?= (int)$stat_faculty ?></div>
        <div class="stat-label">Faculty Members</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">12</div>
        <div class="stat-label">Programs</div>
    </div>
    <div class="stat-item">
        <div class="stat-num"><?= (int)$stat_fac ?></div>
        <div class="stat-label">Facilities</div>
    </div>
</div>

<!-- ═══════════════════════════ DEPARTMENTS ═══════════════════════════ -->
<section class="section-white">
    <div class="section-title">Departments</div>
    <div class="section-sub">Browse all academic departments</div>
    <div class="dept-grid">
        <?php while ($d = mysqli_fetch_assoc($depts_res)): ?>
        <div class="dept-card">
            <div class="dept-icon"><?= e($d['icon']) ?></div>
            <div class="dept-name"><?= e($d['name']) ?></div>
            <div class="dept-meta"><?= (int)$d['faculty_count'] ?> faculty · <?= substr_count($d['programs'], '·') + 1 ?> programs</div>
            <span class="dept-badge"><?= e($d['programs']) ?></span>
        </div>
        <?php endwhile; ?>
    </div>
    <div style="margin-top:22px;text-align:center;">
        <a href="pages/departments.php" class="btn-primary">View All Departments</a>
    </div>
</section>

<!-- ═══════════════════════════ FEATURED TEACHERS ═══════════════════════════ -->
<section class="section">
    <div class="section-title">Featured Faculty</div>
    <div class="section-sub">Meet our distinguished teachers</div>
    <div class="teacher-grid">
        <?php while ($t = mysqli_fetch_assoc($teachers_res)): ?>
        <div class="teacher-card">
            <div class="teacher-photo" style="background:<?= e($t['avatar_color']) ?>">
                <?= e($t['avatar_initials'] ?: getInitials($t['name'])) ?>
            </div>
            <div class="teacher-info">
                <div class="teacher-name"><?= e($t['name']) ?></div>
                <div class="teacher-dept"><?= e($t['department']) ?></div>
                <a href="pages/portfolio.php?id=<?= (int)$t['id'] ?>" class="teacher-link">View Portfolio →</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <div style="margin-top:22px;text-align:center;">
        <a href="pages/teachers.php" class="btn-primary">View All Teachers</a>
    </div>
</section>

<!-- ═══════════════════════════ CTA BANNER ═══════════════════════════ -->
<section style="background:var(--primary);padding:40px 28px;text-align:center;">
    <h2 style="color:#fff;font-size:22px;font-weight:700;margin-bottom:10px;">Join the Faculty Portal Today</h2>
    <p style="color:rgba(255,255,255,.65);font-size:14px;margin-bottom:20px;max-width:480px;margin-left:auto;margin-right:auto;">
        Create an account to access department resources, course materials, and faculty profiles.
    </p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="pages/register.php" class="btn-primary">Create Account</a>
        <a href="pages/login.php"    class="btn-outline">Sign In</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
