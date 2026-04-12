<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

// Handle status update for an application.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $app_id = (int)$_POST['app_id'];
    $status = trim($_POST['status']);
    $allowed = ['Applied', 'Shortlisted', 'Selected', 'Rejected'];
    if (in_array($status, $allowed, true)) {
        $stmtUp = $mysqli->prepare("UPDATE applications SET status=? WHERE id=?");
        $stmtUp->bind_param('si', $status, $app_id);
        $stmtUp->execute();
        $stmtUp->close();
    }
}

$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$resCount = $mysqli->query("SELECT COUNT(*) AS total FROM applications");
$total_rows = ($row = $resCount->fetch_assoc()) ? (int)$row['total'] : 0;
$total_pages = max(1, ceil($total_rows / $per_page));

$sql = "SELECT a.id, a.application_date, a.status, 
               s.student_id, s.name as student_name,
               c.company_id, c.company_name
        FROM applications a
        JOIN students s ON a.student_id = s.id
        JOIN companies c ON a.company_id = c.id
        ORDER BY a.application_date DESC
        LIMIT ? OFFSET ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param('ii', $per_page, $offset);
$stmt->execute();
$applications = $stmt->get_result();

// Fetch lists for "Apply student to company" form
$studentsRes = $mysqli->query("SELECT id, student_id, name FROM students ORDER BY name ASC");
$companiesRes = $mysqli->query("SELECT id, company_id, company_name FROM companies ORDER BY company_name ASC");

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="row mb-4">
    <div class="col-lg-6">
        <h4>Job Applications</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Apply Student to Company</strong>
            </div>
            <div class="card-body">
                <form method="post" action="apply.php">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select student</option>
                            <?php while ($s = $studentsRes->fetch_assoc()): ?>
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
                            <?php while ($c = $companiesRes->fetch_assoc()): ?>
                                <option value="<?php echo $c['id']; ?>">
                                    <?php echo htmlspecialchars($c['company_id'] . ' - ' . $c['company_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Apply</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Applications List</strong>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                        <tr>
                            <th>Student</th>
                            <th>Company</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Update Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if ($applications->num_rows > 0): ?>
                            <?php while ($row = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['student_id'] . ' - ' . $row['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['company_id'] . ' - ' . $row['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['application_date']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td>
                                        <form method="post" class="d-flex">
                                            <input type="hidden" name="app_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" class="form-select form-select-sm me-2">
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
                                <td colspan="5" class="text-center">No applications found.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_pages > 1): ?>
                    <nav>
                        <ul class="pagination">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/../includes/footer.php';
