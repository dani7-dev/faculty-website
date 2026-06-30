<?php
// admin/dashboard.php
require_once 'auth_guard.php';
require_once '../config/db.php';

$pageTitle = 'Dashboard — FUUAST Admin';
$adminPage = 'dashboard';

// Statistics
$stat_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM faculty"))['c']      ?? 0;
$stat_depts    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM departments"))['c']  ?? 0;
$stat_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c']        ?? 0;
$stat_fac      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM facilities"))['c']   ?? 0;

// Recent faculty (latest 10)
$faculty_res = mysqli_query($conn, "SELECT * FROM faculty ORDER BY created_at DESC LIMIT 10");

include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?= e($_SESSION['user_name']) ?>! Here's an overview of the system.</p>
</div>

<!-- Stat Cards -->
<div class="admin-cards">
    <div class="admin-card">
        <div class="admin-card-icon">👩‍🏫</div>
        <div class="admin-card-num"><?= (int)$stat_teachers ?></div>
        <div class="admin-card-label">Total Teachers</div>
    </div>
    <div class="admin-card warn">
        <div class="admin-card-icon">🏛️</div>
        <div class="admin-card-num"><?= (int)$stat_depts ?></div>
        <div class="admin-card-label">Departments</div>
    </div>
    <div class="admin-card succ">
        <div class="admin-card-icon">👥</div>
        <div class="admin-card-num"><?= (int)$stat_users ?></div>
        <div class="admin-card-label">Registered Users</div>
    </div>
    <div class="admin-card info">
        <div class="admin-card-icon">🔧</div>
        <div class="admin-card-num"><?= (int)$stat_fac ?></div>
        <div class="admin-card-label">Facilities</div>
    </div>
</div>

<!-- Faculty Table -->
<div class="panel">
    <div class="panel-head">
        <span class="panel-title">Faculty Members</span>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="text" id="admin-search" class="admin-search" placeholder="🔍 Search faculty…">
            <a href="add_faculty.php" class="btn-add">➕ Add Teacher</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="faculty-table-body">
        <?php
        $i = 1;
        while ($f = mysqli_fetch_assoc($faculty_res)):
        ?>
        <tr>
            <td style="color:var(--muted);"><?= $i++ ?></td>
            <td>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;border-radius:50%;background:<?= e($f['avatar_color']) ?>;
                                display:flex;align-items:center;justify-content:center;
                                color:#fff;font-size:12px;font-weight:700;flex-shrink:0;">
                        <?= e($f['avatar_initials'] ?: getInitials($f['name'])) ?>
                    </div>
                    <span style="font-weight:500;"><?= e($f['name']) ?></span>
                </div>
            </td>
            <td><?= e($f['department']) ?></td>
            <td><?= e($f['designation']) ?></td>
            <td>
                <div class="actions-cell">
                    <a href="../pages/portfolio.php?id=<?= (int)$f['id'] ?>" class="act-btn act-view">👁 View</a>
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
</div>

<?php include 'includes/admin_footer.php'; ?>
