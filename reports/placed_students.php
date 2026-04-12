<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

// Mark a student as selected/placed and record placement.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'], $_POST['company_id'])) {
    $student_id = (int)$_POST['student_id'];
    $company_id = (int)$_POST['company_id'];

    if ($student_id > 0 && $company_id > 0) {
        $placement_date = date('Y-m-d');

        $stmt = $mysqli->prepare("INSERT INTO placements (student_id, company_id, placement_date) VALUES (?,?,?)");
        $stmt->bind_param('iis', $student_id, $company_id, $placement_date);
        $stmt->execute();
        $stmt->close();

        $stmtUp = $mysqli->prepare("UPDATE students SET placement_status='Placed' WHERE id=?");
        $stmtUp->bind_param('i', $student_id);
        $stmtUp->execute();
        $stmtUp->close();
    }
}

// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=placed_students.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Student ID', 'Name', 'Branch', 'Company', 'Package', 'Placement Date']);

    $sql = "SELECT s.student_id, s.name, s.branch,
                   c.company_name, c.package,
                   p.placement_date
            FROM placements p
            JOIN students s ON p.student_id = s.id
            JOIN companies c ON p.company_id = c.id
            ORDER BY p.placement_date DESC";
    $res = $mysqli->query($sql);
    while ($row = $res->fetch_assoc()) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

// Fetch placed students for view
$sqlPlaced = "SELECT s.student_id, s.name, s.branch,
                     c.company_name, c.package,
                     p.placement_date
              FROM placements p
              JOIN students s ON p.student_id = s.id
              JOIN companies c ON p.company_id = c.id
              ORDER BY p.placement_date DESC";
$placed = $mysqli->query($sqlPlaced);

// Data for "mark as selected" form
$eligibleStudents = $mysqli->query("SELECT id, student_id, name FROM students WHERE placement_status <> 'Placed' ORDER BY name ASC");
$companies = $mysqli->query("SELECT id, company_name FROM companies ORDER BY company_name ASC");

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Placed Students Report</h4>
    <a href="?export=csv" class="btn btn-outline-success btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Mark Student as Selected</strong>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select student</option>
                            <?php while ($s = $eligibleStudents->fetch_assoc()): ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo htmlspecialchars($s['student_id'] . ' - ' . $s['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <select name="company_id" class="form-select" required>
                            <option value="">Select company</option>
                            <?php while ($c = $companies->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>">
                                    <?php echo htmlspecialchars($c['company_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Mark as Selected</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Placed Students List</strong>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Branch</th>
                            <th>Company</th>
                            <th>Package</th>
                            <th>Placement Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($placed->num_rows > 0): ?>
                            <?php while ($row = $placed->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['branch']); ?></td>
                                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['package']); ?></td>
                                    <td><?php echo htmlspecialchars($row['placement_date']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No placed students yet.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../includes/footer.php';
