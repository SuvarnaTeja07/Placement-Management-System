<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $mysqli->prepare("SELECT * FROM companies WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$company = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$company) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_id = trim($_POST['company_id'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $industry = trim($_POST['industry'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $package = trim($_POST['package'] ?? '');
    $eligibility_cgpa = trim($_POST['eligibility_cgpa'] ?? '');
    $job_role = trim($_POST['job_role'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    if ($company_id === '' || $company_name === '') {
        $errors[] = 'Company ID and Name are required.';
    }

    if (empty($errors)) {
        $stmtUp = $mysqli->prepare("UPDATE companies SET company_id=?, company_name=?, industry=?, location=?, package=?, eligibility_cgpa=?, job_role=?, deadline=? WHERE id=?");
        $stmtUp->bind_param(
            'sssssdssi',
            $company_id,
            $company_name,
            $industry,
            $location,
            $package,
            $eligibility_cgpa,
            $job_role,
            $deadline,
            $id
        );
        if ($stmtUp->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error: ' . $stmtUp->error;
        }
        $stmtUp->close();
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="mb-3">Edit Company</h4>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="form-section">
    <div class="mb-3">
        <label class="form-label">Company ID</label>
        <input type="text" name="company_id" class="form-control"
               value="<?php echo htmlspecialchars($company['company_id']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Company Name</label>
        <input type="text" name="company_name" class="form-control"
               value="<?php echo htmlspecialchars($company['company_name']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Industry</label>
        <input type="text" name="industry" class="form-control"
               value="<?php echo htmlspecialchars($company['industry']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control"
               value="<?php echo htmlspecialchars($company['location']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Package (LPA)</label>
        <input type="number" step="0.01" name="package" class="form-control"
               value="<?php echo htmlspecialchars($company['package']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Eligibility CGPA</label>
        <input type="number" step="0.01" name="eligibility_cgpa" class="form-control"
               value="<?php echo htmlspecialchars($company['eligibility_cgpa']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Job Role</label>
        <input type="text" name="job_role" class="form-control"
               value="<?php echo htmlspecialchars($company['job_role']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Deadline</label>
        <input type="date" name="deadline" class="form-control"
               value="<?php echo htmlspecialchars($company['deadline']); ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
include __DIR__ . '/../includes/footer.php';
