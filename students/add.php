<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic input sanitization
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $branch = trim($_POST['branch'] ?? '');
    $cgpa = trim($_POST['cgpa'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $graduation_year = trim($_POST['graduation_year'] ?? '');
    $placement_status = trim($_POST['placement_status'] ?? 'Not Placed');

    if ($student_id === '' || $name === '' || $email === '') {
        $errors[] = 'Student ID, Name and Email are required.';
    }

    // Handle resume upload
    $resume_path = null;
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
        $stmt = $mysqli->prepare("INSERT INTO students (student_id, name, email, phone, branch, cgpa, skills, resume_path, graduation_year, placement_status) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param(
            'sssssdssss',
            $student_id,
            $name,
            $email,
            $phone,
            $branch,
            $cgpa,
            $skills,
            $resume_path,
            $graduation_year,
            $placement_status
        );
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
        }
        $stmt->close();
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<h4 class="mb-3">Add Student</h4>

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
        <input type="text" name="student_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Branch</label>
        <input type="text" name="branch" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">CGPA</label>
        <input type="number" step="0.01" name="cgpa" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Skills</label>
        <textarea name="skills" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Resume Upload (PDF/DOC)</label>
        <input type="file" name="resume" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Graduation Year</label>
        <input type="text" name="graduation_year" class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label">Placement Status</label>
        <select name="placement_status" class="form-select">
            <option value="Not Placed">Not Placed</option>
            <option value="Placed">Placed</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
include __DIR__ . '/../includes/footer.php';
