<?php
require_once __DIR__ . '/../includes/company_auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$tab = $_GET['tab'] ?? 'applications';
if (!in_array($tab, ['applications', 'placements'], true)) {
    $tab = 'applications';
}

$companyDbId = (int)($_SESSION['company_db_id'] ?? 0);

// Fetch company profile
$stmtCompany = $mysqli->prepare("SELECT id, company_id, company_name, industry, location, package, eligibility_cgpa, job_role, deadline FROM companies WHERE id=? LIMIT 1");
$stmtCompany->bind_param('i', $companyDbId);
$stmtCompany->execute();
$companyRes = $stmtCompany->get_result();
$company = $companyRes->fetch_assoc();
$stmtCompany->close();

if (!$company) {
    header('Location: ../logout.php');
    exit;
}

$success = $_GET['success'] ?? '';
if (isset($success) && $success !== '') {
    $success = (string)$success;
}

// Handle status updates from company portal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $appId = (int)$_POST['app_id'];
    $status = trim((string)$_POST['status']);

    $allowed = ['Applied', 'Shortlisted', 'Selected', 'Rejected'];
    if ($appId > 0 && in_array($status, $allowed, true)) {
        // Ensure the application belongs to this company
        $stmtAppCheck = $mysqli->prepare("SELECT id, student_id, company_id FROM applications WHERE id=? LIMIT 1");
        $stmtAppCheck->bind_param('i', $appId);
        $stmtAppCheck->execute();
        $appCheckRes = $stmtAppCheck->get_result();
        $appRow = $appCheckRes->fetch_assoc();
        $stmtAppCheck->close();

        if ($appRow && (int)$appRow['company_id'] === $companyDbId) {
            $stmtUp = $mysqli->prepare("UPDATE applications SET status=? WHERE id=?");
            $stmtUp->bind_param('si', $status, $appId);
            $stmtUp->execute();
            $stmtUp->close();

            // If selected, mark as placed (avoid duplicate placements)
            if ($status === 'Selected') {
                $studentId = (int)$appRow['student_id'];
                $placementDate = date('Y-m-d');

                $stmtPlaceCheck = $mysqli->prepare("SELECT id FROM placements WHERE student_id=? AND company_id=? LIMIT 1");
                $stmtPlaceCheck->bind_param('ii', $studentId, $companyDbId);
                $stmtPlaceCheck->execute();
                $placeCheckRes = $stmtPlaceCheck->get_result();
                $existingPlace = $placeCheckRes->fetch_assoc();
                $stmtPlaceCheck->close();

                if (!$existingPlace) {
                    $stmtInsPlace = $mysqli->prepare("INSERT INTO placements (student_id, company_id, placement_date) VALUES (?,?,?)");
                    $stmtInsPlace->bind_param('iis', $studentId, $companyDbId, $placementDate);
                    $stmtInsPlace->execute();
                    $stmtInsPlace->close();

                    $stmtStuUp = $mysqli->prepare("UPDATE students SET placement_status='Placed' WHERE id=?");
                    $stmtStuUp->bind_param('i', $studentId);
                    $stmtStuUp->execute();
                    $stmtStuUp->close();
                }
            }

            header('Location: portal.php?tab=applications&success=' . urlencode('Status updated.'));
            exit;
        }
    }
}

// Fetch company applications
$appsSql = "SELECT a.id, a.application_date, a.status,
                   s.student_id, s.name as student_name, s.branch, s.cgpa
            FROM applications a
            JOIN students s ON a.student_id = s.id
            WHERE a.company_id = ?
            ORDER BY a.application_date DESC";
$stmtApps = $mysqli->prepare($appsSql);
$stmtApps->bind_param('i', $companyDbId);
$stmtApps->execute();
$appsRes = $stmtApps->get_result();
$applications = $appsRes;
$stmtApps->close();

// Fetch placements
$placementsSql = "SELECT p.placement_date,
                          s.student_id, s.name as student_name, s.branch, s.cgpa
                   FROM placements p
                   JOIN students s ON p.student_id = s.id
                   WHERE p.company_id = ?
                   ORDER BY p.placement_date DESC";
$stmtPl = $mysqli->prepare($placementsSql);
$stmtPl->bind_param('i', $companyDbId);
$stmtPl->execute();
$placementsRes = $stmtPl->get_result();
$placements = $placementsRes;
$stmtPl->close();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/company_sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">
        <?php echo $tab === 'placements' ? 'Selected Placements' : 'Company Applications'; ?>
    </h4>
    <div class="d-flex gap-2">
        <a class="btn btn-sm <?php echo $tab === 'applications' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?tab=applications">Applications</a>
        <a class="btn btn-sm <?php echo $tab === 'placements' ? 'btn-warning' : 'btn-outline-warning'; ?>" href="?tab=placements">Placements</a>
    </div>
</div>

<?php if ($success !== ''): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Company Profile</strong>
            </div>
            <div class="card-body">
                <div class="mb-2"><b>Company ID:</b> <?php echo htmlspecialchars($company['company_id']); ?></div>
                <div class="mb-2"><b>Name:</b> <?php echo htmlspecialchars($company['company_name']); ?></div>
                <div class="mb-2"><b>Industry:</b> <?php echo htmlspecialchars((string)$company['industry']); ?></div>
                <div class="mb-2"><b>Package:</b> <?php echo htmlspecialchars((string)$company['package']); ?></div>
                <div class="mb-2"><b>Eligibility CGPA:</b> <?php echo htmlspecialchars((string)$company['eligibility_cgpa']); ?></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <?php if ($tab === 'applications'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Update Application Status</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                            <tr>
                                <th>Student</th>
                                <th>Branch</th>
                                <th>CGPA</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Update</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($applications->num_rows > 0): ?>
                                <?php while ($row = $applications->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['student_id'] . ' - ' . $row['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['branch']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['cgpa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['application_date']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] === 'Selected' ? 'success' : (($row['status'] === 'Rejected' ? 'danger' : 'secondary')); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td class="minw-240">
                                            <form method="post" action="?tab=applications" class="d-flex gap-2 align-items-center">
                                                <input type="hidden" name="app_id" value="<?php echo (int)$row['id']; ?>">
                                                <select name="status" class="form-select form-select-sm" required>
                                                    <?php
                                                    $statuses = ['Applied', 'Shortlisted', 'Selected', 'Rejected'];
                                                    foreach ($statuses as $st):
                                                        ?>
                                                        <option value="<?php echo $st; ?>" <?php echo $row['status'] === $st ? 'selected' : ''; ?>>
                                                            <?php echo $st; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No applications found.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tab === 'placements'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Selected Students</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                            <tr>
                                <th>Student</th>
                                <th>Branch</th>
                                <th>CGPA</th>
                                <th>Placement Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($placements->num_rows > 0): ?>
                                <?php while ($row = $placements->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['student_id'] . ' - ' . $row['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['branch']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['cgpa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['placement_date']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No selected placements yet.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';

