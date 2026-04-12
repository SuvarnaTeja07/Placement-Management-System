<?php
require_once __DIR__ . '/../includes/student_auth_check.php';
require_once __DIR__ . '/../config/db_connect.php';

$tab = $_GET['tab'] ?? 'applications';
if (!in_array($tab, ['applications', 'apply', 'placements', 'profile'], true)) {
    $tab = 'applications';
}

$studentDbId = (int)($_SESSION['student_db_id'] ?? 0);

// Fetch student profile
$stmtStudent = $mysqli->prepare("SELECT id, student_id, name, email, phone, branch, cgpa, skills, resume_path, graduation_year, placement_status FROM students WHERE id=? LIMIT 1");
$stmtStudent->bind_param('i', $studentDbId);
$stmtStudent->execute();
$studentRes = $stmtStudent->get_result();
$student = $studentRes->fetch_assoc();
$stmtStudent->close();

if (!$student) {
    header('Location: ../logout.php');
    exit;
}

// Handle "Apply to Company"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($tab === 'apply') && isset($_POST['company_id'])) {
    $companyId = (int)$_POST['company_id'];
    $applicationDate = date('Y-m-d');
    $status = 'Applied';

    if ($companyId > 0) {
        // Prevent duplicate applications
        $stmtCheck = $mysqli->prepare("SELECT id FROM applications WHERE student_id=? AND company_id=? LIMIT 1");
        $stmtCheck->bind_param('ii', $studentDbId, $companyId);
        $stmtCheck->execute();
        $existsRes = $stmtCheck->get_result();
        $existsRow = $existsRes->fetch_assoc();
        $stmtCheck->close();

        if (!$existsRow) {
            $stmtIns = $mysqli->prepare("INSERT INTO applications (student_id, company_id, application_date, status) VALUES (?,?,?,?)");
            $stmtIns->bind_param('iiss', $studentDbId, $companyId, $applicationDate, $status);
            $stmtIns->execute();
            $stmtIns->close();
        }

        header('Location: portal.php?tab=applications&success=' . urlencode('Application submitted.'));
        exit;
    }
}

// Handle "Update profile" (edit details + replace resume)
$profileErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($tab === 'profile') && isset($_POST['update_profile'])) {
    $student_id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $branch = trim($_POST['branch'] ?? '');
    $cgpa = trim($_POST['cgpa'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $graduation_year = trim($_POST['graduation_year'] ?? '');

    $resume_path_db = (string)($student['resume_path'] ?? '');

    if ($student_id === '' || $name === '' || $email === '') {
        $profileErrors[] = 'Student ID, Name and Email are required.';
    }

    if ($cgpa !== '' && !is_numeric($cgpa)) {
        $profileErrors[] = 'CGPA must be a valid number.';
    }

    // Handle resume upload (optional)
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/resumes/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $origName = (string)($_FILES['resume']['name'] ?? '');
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['pdf', 'doc', 'docx'];
        if ($ext === '' || !in_array($ext, $allowedExt, true)) {
            $profileErrors[] = 'Resume must be a PDF, DOC, or DOCX file.';
        } else {
            $safeStudentId = preg_replace('/[^a-zA-Z0-9_-]/', '_', $student_id !== '' ? $student_id : ($student['student_id'] ?? 'student'));
            $safeName = $safeStudentId . '_' . time() . '.' . $ext;
            $targetPath = $uploadDir . $safeName;
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetPath)) {
                $resume_path_db = 'uploads/resumes/' . $safeName;
            } else {
                $profileErrors[] = 'Failed to upload resume.';
            }
        }
    }

    if (empty($profileErrors)) {
        $stmtUp = $mysqli->prepare("
            UPDATE students
            SET student_id=?, name=?, email=?, phone=?, branch=?, cgpa=?, skills=?, resume_path=?, graduation_year=?
            WHERE id=?
        ");
        $cgpa_num = $cgpa === '' ? null : (float)$cgpa;
        $stmtUp->bind_param(
            'sssssdsssi',
            $student_id,
            $name,
            $email,
            $phone,
            $branch,
            $cgpa_num,
            $skills,
            $resume_path_db,
            $graduation_year,
            $studentDbId
        );

        if ($stmtUp->execute()) {
            $_SESSION['student_name'] = $name;
            header('Location: portal.php?tab=profile&success=' . urlencode('Profile updated successfully.'));
            exit;
        }
        $profileErrors[] = 'Database error: ' . $stmtUp->error;
        $stmtUp->close();
    }
}

// Fetch data for UI
$success = $_GET['success'] ?? '';
if (isset($success) && $success !== '') {
    $success = (string)$success;
}

// Companies list for applying
$companiesRes = $mysqli->query("SELECT id, company_id, company_name, package, eligibility_cgpa, job_role, deadline FROM companies ORDER BY company_name ASC");

// Student applications
$appsSql = "SELECT a.id, a.application_date, a.status,
                   c.company_id, c.company_name, c.industry, c.location, c.package, c.deadline
            FROM applications a
            JOIN companies c ON a.company_id = c.id
            WHERE a.student_id = ?
            ORDER BY a.application_date DESC";
$stmtApps = $mysqli->prepare($appsSql);
$stmtApps->bind_param('i', $studentDbId);
$stmtApps->execute();
$appsRes = $stmtApps->get_result();
$applications = $appsRes;
$stmtApps->close();

// Placements for student
$placementsSql = "SELECT p.placement_date,
                          c.company_id, c.company_name, c.package, c.job_role
                   FROM placements p
                   JOIN companies c ON p.company_id = c.id
                   WHERE p.student_id = ?
                   ORDER BY p.placement_date DESC";
$stmtPl = $mysqli->prepare($placementsSql);
$stmtPl->bind_param('i', $studentDbId);
$stmtPl->execute();
$placementsRes = $stmtPl->get_result();
$placements = $placementsRes;
$stmtPl->close();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/student_sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">
        <?php
        echo $tab === 'apply'
            ? 'Apply to Companies'
            : ($tab === 'placements' ? 'My Placements' : ($tab === 'profile' ? 'Edit Profile' : 'My Applications'));
        ?>
    </h4>
    <div class="d-flex gap-2">
        <a class="btn btn-sm <?php echo $tab === 'applications' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?tab=applications">Applications</a>
        <a class="btn btn-sm <?php echo $tab === 'apply' ? 'btn-success' : 'btn-outline-success'; ?>" href="?tab=apply">Apply</a>
        <a class="btn btn-sm <?php echo $tab === 'placements' ? 'btn-warning' : 'btn-outline-warning'; ?>" href="?tab=placements">Placements</a>
        <a class="btn btn-sm <?php echo $tab === 'profile' ? 'btn-info' : 'btn-outline-info'; ?>" href="?tab=profile">Profile</a>
    </div>
</div>

<?php if ($success !== ''): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Student Profile</strong>
            </div>
            <div class="card-body">
                <div class="mb-2"><b>Student ID:</b> <?php echo htmlspecialchars($student['student_id']); ?></div>
                <div class="mb-2"><b>Name:</b> <?php echo htmlspecialchars($student['name']); ?></div>
                <div class="mb-2"><b>Branch:</b> <?php echo htmlspecialchars($student['branch']); ?></div>
                <div class="mb-2"><b>CGPA:</b> <?php echo htmlspecialchars((string)$student['cgpa']); ?></div>
                <div class="mb-2"><b>Status:</b> <?php echo htmlspecialchars($student['placement_status']); ?></div>
                <?php if (!empty($student['resume_path'])): ?>
                    <div class="mt-3">
                        <div class="small text-muted mb-2"><b>Resume:</b></div>
                        <a class="btn btn-sm btn-outline-primary" href="../<?php echo htmlspecialchars($student['resume_path']); ?>" target="_blank">
                            <i class="bi bi-file-earmark-text me-1"></i>View Resume
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <?php if ($tab === 'apply'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Apply to a Company</strong>
                </div>
                <div class="card-body">
                    <form method="post" action="?tab=apply">
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <select name="company_id" class="form-select" required>
                                <option value="">Select company</option>
                                <?php while ($c = $companiesRes->fetch_assoc()): ?>
                                    <option value="<?php echo (int)$c['id']; ?>">
                                        <?php echo htmlspecialchars($c['company_id'] . ' - ' . $c['company_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button class="btn btn-success" type="submit">Apply</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tab === 'profile'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Edit your details & upload resume</strong>
                </div>
                <div class="card-body">
                    <?php if (!empty($profileErrors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($profileErrors as $e): ?>
                                <div><?php echo htmlspecialchars($e); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="?tab=profile" enctype="multipart/form-data">
                        <input type="hidden" name="update_profile" value="1" />

                        <div class="row g-2">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Student ID</label>
                                <input type="text" name="student_id" class="form-control" value="<?php echo htmlspecialchars($_POST['student_id'] ?? $student['student_id']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($_POST['name'] ?? $student['name']); ?>" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email'] ?? $student['email']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($_POST['phone'] ?? $student['phone']); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch</label>
                                <input type="text" name="branch" class="form-control" value="<?php echo htmlspecialchars($_POST['branch'] ?? $student['branch']); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">CGPA</label>
                                <input type="number" step="0.01" name="cgpa" class="form-control" value="<?php echo htmlspecialchars((string)($_POST['cgpa'] ?? $student['cgpa'])); ?>">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Skills</label>
                                <textarea name="skills" class="form-control" rows="3"><?php echo htmlspecialchars($_POST['skills'] ?? $student['skills']); ?></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Graduation Year</label>
                                <input type="text" name="graduation_year" class="form-control" value="<?php echo htmlspecialchars($_POST['graduation_year'] ?? $student['graduation_year']); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Upload/Replace Resume</label>
                                <input type="file" name="resume" class="form-control">
                                <?php if (!empty($student['resume_path'])): ?>
                                    <div class="small text-muted mt-2">
                                        Current:
                                        <a href="../<?php echo htmlspecialchars($student['resume_path']); ?>" target="_blank">
                                            View Resume
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-save2 me-1"></i>Update Profile
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tab === 'applications'): ?>
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <strong>Applications</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                            <tr>
                                <th>Company</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Package</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($applications->num_rows > 0): ?>
                                <?php while ($row = $applications->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($row['company_name']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['application_date']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $row['status'] === 'Selected' ? 'success' : (($row['status'] === 'Rejected' ? 'danger' : 'secondary')); ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars((string)$row['package']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No applications yet.</td>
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
                    <strong>Placements</strong>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                            <tr>
                                <th>Company</th>
                                <th>Package</th>
                                <th>Placement Date</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php if ($placements->num_rows > 0): ?>
                                <?php while ($row = $placements->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                                        <td><?php echo htmlspecialchars((string)$row['package']); ?></td>
                                        <td><?php echo htmlspecialchars($row['placement_date']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">No placements yet.</td>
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

