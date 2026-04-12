<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="mb-4">Reports & Placement Results</h4>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Placed Students Report</h5>
                <p class="card-text small flex-grow-1">
                    View and export list of all placed students with their company details.
                </p>
                <a href="placed_students.php" class="btn btn-primary btn-sm mt-2">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Company-wise Placements</h5>
                <p class="card-text small flex-grow-1">
                    See number of students placed in each company and export to CSV.
                </p>
                <a href="company_wise.php" class="btn btn-primary btn-sm mt-2">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Branch-wise Placements</h5>
                <p class="card-text small flex-grow-1">
                    Explore placement statistics by branch and export to CSV.
                </p>
                <a href="branch_wise.php" class="btn btn-primary btn-sm mt-2">View Report</a>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../includes/footer.php';
