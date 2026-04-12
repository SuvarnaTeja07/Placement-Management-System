<?php
// Sidebar navigation for student portal.
?>
<?php
$tab = $_GET['tab'] ?? 'applications';
?>

<!-- Sidebar-->
<div class="border-end bg-dark" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-primary text-white text-center py-3">
        Student Portal
    </div>

    <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'applications' ? ' active' : ''; ?>" href="portal.php?tab=applications">
            <i class="bi bi-list-ul me-2"></i>My Applications
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'apply' ? ' active' : ''; ?>" href="portal.php?tab=apply">
            <i class="bi bi-bag-check me-2"></i>Apply to Companies
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'placements' ? ' active' : ''; ?>" href="portal.php?tab=placements">
            <i class="bi bi-award me-2"></i>My Placements
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'profile' ? ' active' : ''; ?>" href="portal.php?tab=profile">
            <i class="bi bi-person-gear me-2"></i>Profile
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3" href="../logout.php">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </a>
    </div>
</div>

<!-- Page content wrapper-->
<div id="page-content-wrapper">
    <!-- Top navigation-->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container-fluid">
            <button class="btn btn-outline-primary" id="sidebarToggle"><i class="bi bi-list"></i></button>
            <span class="navbar-brand ms-3">Placement Management System</span>
            <div class="d-flex ms-auto">
                <span class="navbar-text me-3">
                    <?php echo isset($_SESSION['student_name']) ? htmlspecialchars($_SESSION['student_name']) : 'Student'; ?>
                </span>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Page content-->
    <div class="container-fluid py-4">

