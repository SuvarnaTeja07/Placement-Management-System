<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $mysqli->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $branch = trim($_POST['branch'] ?? '');
    $cgpa = trim($_POST['cgpa'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $graduation_year = trim($_POST['graduation_year'] ?? '');
    $placement_status = trim($_POST['placement_status'] ?? 'Not Placed');
    $resume_path = $student['resume_path'];

    if ($student_id === '' || $name === '' || $email === '') {
        $errors[] = 'Student ID, Name and Email are required.';
    }

    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/resumes/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $ext = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $student_id) . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $safeName;
        if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetPath)) {
            $resume_path = 'uploads/resumes/' . $safeName;
        } else {
            $errors[] = 'Failed to upload resume.';
        }
    }

    if (empty($errors)) {
        $stmtUp = $mysqli->prepare("UPDATE students SET student_id=?, name=?, email=?, phone=?, branch=?, cgpa=?, skills=?, resume_path=?, graduation_year=?, placement_status=? WHERE id=?");
        $stmtUp->bind_param(
            'sssssdssssi',
            $student_id,
            $name,
            $email,
            $phone,
            $branch,
            $cgpa,
            $skills,
            $resume_path,
            $graduation_year,
            $placement_status,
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

<h4 class="mb-3">Edit Student</h4>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
            <div><?php echo htmlspecialchars($e); ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-section">
    <div class="mb-3">
        <label class="form-label">Student ID</label>
        <input type="text" name="student_id" class="form-control"
               value="<?php echo htmlspecialchars($student['student_id']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control"
               value="<?php echo htmlspecialchars($student['name']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?php echo htmlspecialchars($student['email']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control"
               value="<?php echo htmlspecialchars($student['phone']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Branch</label>
        <input type="text" name="branch" class="form-control"
               value="<?php echo htmlspecialchars($student['branch']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">CGPA</label>
        <input type="number" step="0.01" name="cgpa" class="form-control"
               value="<?php echo htmlspecialchars($student['cgpa']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Skills</label>
        <textarea name="skills" class="form-control" rows="3"><?php echo htmlspecialchars($student['skills']); ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Resume Upload (leave blank to keep existing)</label>
        <input type="file" name="resume" class="form-control">
        <?php if (!empty($student['resume_path'])): ?>
            <small>Current: <a href="<?php echo htmlspecialchars('../' . $student['resume_path']); ?>" target="_blank">View Resume</a></small>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label class="form-label">Graduation Year</label>
        <input type="text" name="graduation_year" class="form-control"
               value="<?php echo htmlspecialchars($student['graduation_year']); ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Placement Status</label>
        <select name="placement_status" class="form-select">
            <option value="Not Placed" <?php echo $student['placement_status'] === 'Not Placed' ? 'selected' : ''; ?>>Not Placed</option>
            <option value="Placed" <?php echo $student['placement_status'] === 'Placed' ? 'selected' : ''; ?>>Placed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
include __DIR__ . '/../includes/footer.php';
