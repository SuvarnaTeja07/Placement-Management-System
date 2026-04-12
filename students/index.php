<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

// Simple pagination and search for students list.
$per_page = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

$search = trim($_GET['search'] ?? '');
$where = '';
$params = [];
$types = '';

if ($search !== '') {
    $where = "WHERE student_id LIKE CONCAT('%', ?, '%')
              OR name LIKE CONCAT('%', ?, '%')
              OR email LIKE CONCAT('%', ?, '%')
              OR phone LIKE CONCAT('%', ?, '%')";
    $params = [$search, $search, $search, $search];
    $types = 'ssss';
}

// Count total
if ($where) {
    $stmtCount = $mysqli->prepare("SELECT COUNT(*) AS total FROM students $where");
    $stmtCount->bind_param($types, ...$params);
    $stmtCount->execute();
    $resCount = $stmtCount->get_result();
    $total_rows = ($row = $resCount->fetch_assoc()) ? (int)$row['total'] : 0;
    $stmtCount->close();
} else {
    $resCount = $mysqli->query("SELECT COUNT(*) AS total FROM students");
    $total_rows = ($row = $resCount->fetch_assoc()) ? (int)$row['total'] : 0;
}

$total_pages = max(1, ceil($total_rows / $per_page));

// Fetch rows
if ($where) {
    $sql = "SELECT * FROM students $where ORDER BY id DESC LIMIT ? OFFSET ?";
    $stmt = $mysqli->prepare($sql);
    $types_fetch = $types . 'ii';
    $params_fetch = array_merge($params, [$per_page, $offset]);
    $stmt->bind_param($types_fetch, ...$params_fetch);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $stmt = $mysqli->prepare("SELECT * FROM students ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param('ii', $per_page, $offset);
    $stmt->execute();
    $students = $stmt->get_result();
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Students</h4>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Add Student</a>
</div>

<form class="row g-2 mb-3" method="get" action="">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search by ID, name, email, phone"
               value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Search</button>
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
        <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Branch</th>
            <th>CGPA</th>
            <th>Graduation Year</th>
            <th>Placement Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($students->num_rows > 0): ?>
            <?php while ($row = $students->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['branch']); ?></td>
                    <td><?php echo htmlspecialchars($row['cgpa']); ?></td>
                    <td><?php echo htmlspecialchars($row['graduation_year']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $row['placement_status'] === 'Placed' ? 'success' : 'secondary'; ?>">
                            <?php echo htmlspecialchars($row['placement_status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Are you sure you want to delete this student?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="text-center">No students found.</td>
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
                    <a class="page-link"
                       href="?page=<?php echo $i; ?><?php echo $search !== '' ? '&search=' . urlencode($search) : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php
include __DIR__ . '/../includes/footer.php';
