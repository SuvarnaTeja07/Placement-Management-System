<?php
// Sidebar navigation for company portal.
?>
<?php
$tab = $_GET['tab'] ?? 'applications';
?>

<!-- Sidebar-->
<div class="border-end bg-dark" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-warning text-dark text-center py-3">
        Company Portal
    </div>

    <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'applications' ? ' active' : ''; ?>" href="portal.php?tab=applications">
            <i class="bi bi-collection me-2"></i>Company Applications
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $tab === 'placements' ? ' active' : ''; ?>" href="portal.php?tab=placements">
            <i class="bi bi-award me-2"></i>Selected Placements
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
                    <?php echo isset($_SESSION['company_name']) ? htmlspecialchars($_SESSION['company_name']) : 'Company'; ?>
                </span>
                <a href="../logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Page content-->
    <div class="container-fluid py-4">

