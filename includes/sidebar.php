<?php
// Sidebar navigation for admin panel.
$baseUrl = $baseUrl ?? '/placement-management-system';

$activeKey = '';
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (is_string($requestPath) && $baseUrl !== '' && $baseUrl !== '/' && strpos($requestPath, $baseUrl) === 0) {
    $requestPath = substr($requestPath, strlen($baseUrl));
}
$requestPath = is_string($requestPath) ? trim($requestPath, '/') : '';

if ($requestPath === 'dashboard.php') {
    $activeKey = 'dashboard';
} elseif (strpos($requestPath, 'students/') === 0) {
    $activeKey = 'students';
} elseif (strpos($requestPath, 'companies/') === 0) {
    $activeKey = 'companies';
} elseif (strpos($requestPath, 'applications/') === 0) {
    $activeKey = 'applications';
} elseif (strpos($requestPath, 'reports/') === 0) {
    $activeKey = 'reports';
}
?>
<!-- Sidebar-->
<div class="border-end bg-dark" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-primary text-white text-center py-3">
        Placement Admin
    </div>
    <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $activeKey === 'dashboard' ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/dashboard.php">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $activeKey === 'students' ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/students/index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Students
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $activeKey === 'companies' ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/companies/index.php">
            <i class="bi bi-building me-2"></i>Companies
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $activeKey === 'applications' ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/applications/index.php">
            <i class="bi bi-file-earmark-text me-2"></i>Applications
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3<?php echo $activeKey === 'reports' ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($baseUrl); ?>/reports/index.php">
            <i class="bi bi-graph-up-arrow me-2"></i>Reports
        </a>
        <a class="list-group-item list-group-item-action list-group-item-dark p-3" href="<?php echo htmlspecialchars($baseUrl); ?>/logout.php">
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
                    <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
                </span>
                <button class="btn btn-sm btn-outline-secondary me-2" type="button" data-action="toggle-theme" title="Toggle theme">
                    <i class="bi bi-moon-stars"></i>
                </button>

                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i>
                        <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li class="dropdown-header">Signed in</li>
                        <li>
                            <span class="dropdown-item-text px-3">
                                <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a href="<?php echo htmlspecialchars($baseUrl); ?>/logout.php" class="dropdown-item">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page content-->
    <div class="container-fluid py-4">
