<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$resCount = $mysqli->query("SELECT COUNT(*) AS total FROM companies");
$total_rows = ($row = $resCount->fetch_assoc()) ? (int)$row['total'] : 0;
$total_pages = max(1, ceil($total_rows / $per_page));

$stmt = $mysqli->prepare("SELECT * FROM companies ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param('ii', $per_page, $offset);
$stmt->execute();
$companies = $stmt->get_result();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Companies</h4>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Add Company</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
        <tr>
            <th>Company ID</th>
            <th>Name</th>
            <th>Industry</th>
            <th>Location</th>
            <th>Package (LPA)</th>
            <th>Eligibility CGPA</th>
            <th>Job Role</th>
            <th>Deadline</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($companies->num_rows > 0): ?>
            <?php while ($row = $companies->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['company_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['industry']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['package']); ?></td>
                    <td><?php echo htmlspecialchars($row['eligibility_cgpa']); ?></td>
                    <td><?php echo htmlspecialchars($row['job_role']); ?></td>
                    <td><?php echo htmlspecialchars($row['deadline']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Are you sure you want to delete this company?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center">No companies found.</td>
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

<?php
include __DIR__ . '/../includes/footer.php';
