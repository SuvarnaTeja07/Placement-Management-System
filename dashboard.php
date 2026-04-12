<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db_connect.php';

// Fetch statistics for dashboard cards
function count_table($mysqli, $table)
{
    $sql = "SELECT COUNT(*) AS total FROM {$table}";
    $result = $mysqli->query($sql);
    if ($row = $result->fetch_assoc()) {
        return (int)$row['total'];
    }
    return 0;
}

// Total numbers
$total_students = count_table($mysqli, 'students');
$total_companies = count_table($mysqli, 'companies');
$total_applications = count_table($mysqli, 'applications');

// Total placed students (placement_status = 'Placed')
$stmtPlaced = $mysqli->prepare("SELECT COUNT(*) AS total FROM students WHERE placement_status = 'Placed'");
$stmtPlaced->execute();
$resPlaced = $stmtPlaced->get_result();
$total_placed = ($row = $resPlaced->fetch_assoc()) ? (int)$row['total'] : 0;
$stmtPlaced->close();

// Branch-wise placements for chart
$branch_labels = [];
$branch_counts = [];
$sqlBranch = "SELECT branch, COUNT(*) AS total FROM students WHERE placement_status = 'Placed' GROUP BY branch";
$resultBranch = $mysqli->query($sqlBranch);
while ($row = $resultBranch->fetch_assoc()) {
    $branch_labels[] = $row['branch'];
    $branch_counts[] = (int)$row['total'];
}

// Company-wise selections for chart
$company_labels = [];
$company_counts = [];
$sqlCompany = "SELECT c.company_name, COUNT(*) AS total 
               FROM placements p 
               JOIN companies c ON p.company_id = c.id 
               GROUP BY p.company_id";
$resultCompany = $mysqli->query($sqlCompany);
while ($row = $resultCompany->fetch_assoc()) {
    $company_labels[] = $row['company_name'];
    $company_counts[] = (int)$row['total'];
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-stat text-white bg-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="card-title mb-1">Total Students</h6>
                        <h2 class="mb-0"><?php echo $total_students; ?></h2>
                    </div>
                    <div class="stat-icon bg-white bg-opacity-15">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat text-white bg-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="card-title mb-1">Total Companies</h6>
                        <h2 class="mb-0"><?php echo $total_companies; ?></h2>
                    </div>
                    <div class="stat-icon bg-white bg-opacity-15">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat text-white bg-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="card-title mb-1">Total Applications</h6>
                        <h2 class="mb-0"><?php echo $total_applications; ?></h2>
                    </div>
                    <div class="stat-icon bg-white bg-opacity-15">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat text-white bg-warning h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h6 class="card-title mb-1">Placed Students</h6>
                        <h2 class="mb-0"><?php echo $total_placed; ?></h2>
                    </div>
                    <div class="stat-icon bg-white bg-opacity-15">
                        <i class="bi bi-award"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0">Branch-wise Placements</h6>
            </div>
            <div class="card-body">
                <canvas id="branchChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0">Company-wise Selections</h6>
            </div>
            <div class="card-body">
                <canvas id="companyChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Chart.js configuration data for assets/js/script.js (UI-only).
    window.__dashboardChartData = {
        branchLabels: <?php echo json_encode($branch_labels); ?>,
        branchCounts: <?php echo json_encode($branch_counts); ?>,
        companyLabels: <?php echo json_encode($company_labels); ?>,
        companyCounts: <?php echo json_encode($company_counts); ?>
    };
</script>

<?php
include __DIR__ . '/includes/footer.php';
