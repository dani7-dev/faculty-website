<?php
// admin/includes/sidebar.php
$adminPage = $adminPage ?? '';
?>
<aside class="sidebar">
    <div class="sidebar-logo">
        <div style="font-size:22px;margin-bottom:4px;">🎓</div>
        <div class="sidebar-logo-txt">FUUAST Admin</div>
        <div class="sidebar-logo-sub">Faculty Management</div>
    </div>

    <a href="dashboard.php"   class="sidebar-item <?= $adminPage === 'dashboard'   ? 'active' : '' ?>">
        <span class="si">🏠</span> Dashboard
    </a>
    <a href="faculty.php"     class="sidebar-item <?= $adminPage === 'faculty'     ? 'active' : '' ?>">
        <span class="si">👩‍🏫</span> Teachers
    </a>
    <a href="departments.php" class="sidebar-item <?= $adminPage === 'departments' ? 'active' : '' ?>">
        <span class="si">🏛️</span> Departments
    </a>
    <a href="users.php"       class="sidebar-item <?= $adminPage === 'users'       ? 'active' : '' ?>">
        <span class="si">👥</span> Users
    </a>
    <a href="facilities.php"  class="sidebar-item <?= $adminPage === 'facilities'  ? 'active' : '' ?>">
        <span class="si">🔧</span> Facilities
    </a>
    <a href="add_faculty.php" class="sidebar-item <?= $adminPage === 'add_faculty' ? 'active' : '' ?>">
        <span class="si">➕</span> Add Teacher
    </a>
    <a href="../index.php"    class="sidebar-item" style="margin-top:auto;">
        <span class="si">🌐</span> View Site
    </a>
    <a href="../pages/logout.php" class="sidebar-item" style="color:rgba(239,68,68,.8);">
        <span class="si">🚪</span> Logout
    </a>
</aside>
