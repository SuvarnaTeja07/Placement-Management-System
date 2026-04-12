<?php
// Placement Management System - signup (Admin/Students/Companies)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/config/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string)($_POST['action'] ?? ''));

    if ($action === 'admin_register') {
        $admin_username = trim((string)($_POST['admin_username'] ?? ''));
        $admin_password = trim((string)($_POST['admin_password'] ?? ''));
        $admin_password_confirm = trim((string)($_POST['admin_password_confirm'] ?? ''));

        if ($admin_username === '' || $admin_password === '' || $admin_password_confirm === '') {
            $error = 'Please fill username and both password fields.';
        } elseif ($admin_password !== $admin_password_confirm) {
            $error = 'Passwords do not match.';
        } else {
            $hash = password_hash($admin_password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare('INSERT INTO admin (username, password) VALUES (?, ?)');
            $stmt->bind_param('ss', $admin_username, $hash);

            if ($stmt->execute()) {
                $success = 'Admin account created successfully. You can login now.';
            } else {
                $error = 'Could not create admin account. Username may already exist.';
            }
            $stmt->close();
        }
    }

    if ($action === 'student_register') {
        $student_id = trim((string)($_POST['student_id'] ?? ''));
        $student_name = trim((string)($_POST['student_name'] ?? ''));
        $student_email = trim((string)($_POST['student_email'] ?? ''));
        $student_phone = trim((string)($_POST['student_phone'] ?? ''));
        $student_branch = trim((string)($_POST['student_branch'] ?? ''));
        $student_cgpa = trim((string)($_POST['student_cgpa'] ?? ''));
        $student_skills = trim((string)($_POST['student_skills'] ?? ''));
        $student_resume_path = trim((string)($_POST['student_resume_path'] ?? ''));
        $student_graduation_year = trim((string)($_POST['student_graduation_year'] ?? ''));

        if ($student_id === '' || $student_name === '' || $student_email === '' || $student_phone === '' || $student_branch === '' || $student_cgpa === '' || $student_graduation_year === '') {
            $error = 'Please fill all required student fields.';
        } else {
            $cgpa_num = (float)$student_cgpa;
            if ($cgpa_num < 0) {
                $error = 'CGPA must be a valid number.';
            } else {
                $stmt = $mysqli->prepare('
                    INSERT INTO students (student_id, name, email, phone, branch, cgpa, skills, resume_path, graduation_year)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $resume_path_db = $student_resume_path !== '' ? $student_resume_path : null;
                $stmt->bind_param(
                    'sssssdsss',
                    $student_id,
                    $student_name,
                    $student_email,
                    $student_phone,
                    $student_branch,
                    $cgpa_num,
                    $student_skills,
                    $resume_path_db,
                    $student_graduation_year
                );

                if ($stmt->execute()) {
                    $success = 'Student registered successfully. You can login now.';
                } else {
                    $error = 'Could not register student. Student ID might already exist.';
                }
                $stmt->close();
            }
        }
    }

    if ($action === 'company_register') {
        $company_id = trim((string)($_POST['company_id'] ?? ''));
        $company_name = trim((string)($_POST['company_name'] ?? ''));
        $company_industry = trim((string)($_POST['company_industry'] ?? ''));
        $company_location = trim((string)($_POST['company_location'] ?? ''));
        $company_package = trim((string)($_POST['company_package'] ?? ''));
        $company_eligibility_cgpa = trim((string)($_POST['company_eligibility_cgpa'] ?? ''));
        $company_job_role = trim((string)($_POST['company_job_role'] ?? ''));
        $company_deadline = trim((string)($_POST['company_deadline'] ?? ''));

        if ($company_id === '' || $company_name === '' || $company_package === '' || $company_eligibility_cgpa === '' || $company_deadline === '') {
            $error = 'Please fill all required company fields.';
        } else {
            $package_num = (float)$company_package;
            $eligibility_cgpa_num = (float)$company_eligibility_cgpa;
            if ($package_num < 0 || $eligibility_cgpa_num < 0) {
                $error = 'Package and eligibility CGPA must be valid numbers.';
            } else {
                $stmt = $mysqli->prepare('
                    INSERT INTO companies (company_id, company_name, industry, location, package, eligibility_cgpa, job_role, deadline)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ');
                $stmt->bind_param(
                    'ssssddss',
                    $company_id,
                    $company_name,
                    $company_industry,
                    $company_location,
                    $package_num,
                    $eligibility_cgpa_num,
                    $company_job_role,
                    $company_deadline
                );

                if ($stmt->execute()) {
                    $success = 'Company registered successfully. You can login now.';
                } else {
                    $error = 'Could not register company. Company ID might already exist.';
                }
                $stmt->close();
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Placement Management System - Signup</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg1:#ffffff;
      --bg2:#e8f4ff;
      --primary:#2563eb;
      --primary2:#38bdf8;
      --text:#0f172a;
      --muted:#64748b;
      --shadow: 0 18px 50px rgba(2, 132, 199, 0.14);
      --shadow-soft: 0 10px 26px rgba(2, 132, 199, 0.10);
      --ring: rgba(37, 99, 235, 0.18);
      --card-bg: rgba(255,255,255,0.9);
    }

    * { box-sizing: border-box; }
    body{
      margin: 0;
      font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: linear-gradient(135deg, var(--bg1) 0%, var(--bg2) 100%);
    }

    .container{
      width: 100%;
      max-width: 920px;
      display: flex;
      justify-content: center;
    }

    .login-shell{
      width: 100%;
      max-width: 720px;
      background: var(--card-bg);
      border: 1px solid rgba(15, 23, 42, 0.06);
      border-radius: 18px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .login-inner{
      padding: 28px 26px 18px;
    }

    header{
      text-align: center;
      margin-bottom: 18px;
    }

    header .title{
      font-weight: 700;
      font-size: 20px;
      letter-spacing: 0.2px;
      margin-bottom: 4px;
    }

    header .subtitle{
      color: var(--muted);
      font-size: 13px;
      font-weight: 500;
    }

    .roles{
      display: flex;
      gap: 14px;
      justify-content: center;
      margin: 16px 0 18px;
    }

    @media (max-width: 520px){
      .roles{ gap: 10px; }
    }

    .role-card{
      flex: 1;
      min-width: 0;
      border: 1px solid rgba(15, 23, 42, 0.12);
      border-radius: 14px;
      background: rgba(255,255,255,0.75);
      padding: 14px 12px;
      cursor: pointer;
      text-align: center;
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease, background .18s ease;
      user-select: none;
      position: relative;
      box-shadow: 0 0 0 rgba(0,0,0,0);
    }

    .role-card:hover{
      transform: translateY(-2px);
      box-shadow: var(--shadow-soft);
    }

    .role-card .icon{
      width: 52px;
      height: 52px;
      border-radius: 14px;
      margin: 0 auto 8px;
      display: grid;
      place-items: center;
      background: linear-gradient(135deg, rgba(37,99,235,0.10), rgba(56,189,248,0.12));
      border: 1px solid rgba(37,99,235,0.14);
    }

    .role-card .label{
      font-weight: 600;
      font-size: 13px;
      color: rgba(15, 23, 42, 0.88);
    }

    .role-card.selected{
      border-color: rgba(37, 99, 235, 0.75);
      box-shadow: 0 16px 40px rgba(37, 99, 235, 0.18);
      background: rgba(37, 99, 235, 0.04);
      transform: translateY(-2px);
    }

    .check{
      position: absolute;
      right: 10px;
      top: 10px;
      width: 24px;
      height: 24px;
      border-radius: 999px;
      background: linear-gradient(135deg, var(--primary), var(--primary2));
      color: #fff;
      display: grid;
      place-items: center;
      font-size: 12px;
      opacity: 0;
      transform: scale(0.85);
      transition: opacity .16s ease, transform .16s ease;
      box-shadow: 0 10px 20px rgba(37,99,235,0.25);
    }

    .role-card.selected .check{
      opacity: 1;
      transform: scale(1);
    }

    .panel{
      display: none;
    }
    .panel.active{
      display: block;
    }

    .alert{
      font-size: 13px;
      padding: 10px 12px;
      border-radius: 12px;
      margin: 0 0 14px;
      border: 1px solid rgba(15, 23, 42, 0.12);
      background: rgba(255,255,255,0.75);
      color: var(--text);
    }
    .alert.alert-error{
      background: rgba(254,226,226,0.65);
      border-color: rgba(185,28,28,0.25);
      color: #991b1b;
    }
    .alert.alert-success{
      background: rgba(220,252,231,0.65);
      border-color: rgba(16,185,129,0.25);
      color: #065f46;
    }

    form{
      margin-top: 12px;
    }

    .field{
      margin: 12px 0;
    }

    label{
      display: block;
      font-size: 12px;
      color: var(--muted);
      font-weight: 600;
      margin-bottom: 7px;
    }

    input, textarea{
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid rgba(15, 23, 42, 0.14);
      outline: none;
      font-size: 14px;
      background: rgba(255,255,255,0.9);
      transition: box-shadow .16s ease, border-color .16s ease;
    }

    textarea{
      resize: vertical;
      min-height: 88px;
    }

    input:focus, textarea:focus{
      border-color: rgba(37, 99, 235, 0.6);
      box-shadow: 0 0 0 4px var(--ring);
    }

    .btn{
      width: 100%;
      margin-top: 14px;
      padding: 12px 14px;
      border: 0;
      border-radius: 14px;
      cursor: pointer;
      color: white;
      font-weight: 700;
      font-size: 14px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary2) 100%);
      box-shadow: 0 16px 40px rgba(37,99,235,0.22);
      transition: transform .16s ease, filter .16s ease, box-shadow .16s ease;
    }

    .btn:hover{
      transform: translateY(-2px);
      filter: saturate(1.05);
      box-shadow: 0 20px 55px rgba(37,99,235,0.28);
    }

    footer{
      text-align: center;
      padding: 14px 26px 22px;
      color: var(--muted);
      font-size: 12px;
      border-top: 1px solid rgba(15, 23, 42, 0.06);
      background: rgba(255,255,255,0.6);
    }

    footer a{
      color: var(--primary);
      font-weight: 600;
      text-decoration: none;
    }
    footer a:hover{ text-decoration: underline; }
  </style>
</head>

<body>
  <div class="container">
    <div class="login-shell">
      <div class="login-inner">
        <header>
          <div class="title">Placement Management System</div>
          <div class="subtitle">Choose your account type</div>
        </header>

        <?php if ($error !== ''): ?>
          <div class="alert alert-error">
            <?php echo htmlspecialchars($error); ?>
          </div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
          <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
          </div>
        <?php endif; ?>

        <div class="roles" role="group" aria-label="Role selection">
          <div class="role-card" tabindex="0" data-role="admin" aria-pressed="false" id="role-admin">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M12 2l8 4v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z" stroke="#2563eb" stroke-width="2" stroke-linejoin="round"/>
                <path d="M9.5 12l1.8 1.8L15.5 9.6" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div class="label">Admin</div>
          </div>

          <div class="role-card" tabindex="0" data-role="student" aria-pressed="false" id="role-student">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M3 8l9-4 9 4-9 4-9-4z" stroke="#06b6d4" stroke-width="2" stroke-linejoin="round"/>
                <path d="M7 10v6c0 1 2 3 5 3s5-2 5-3v-6" stroke="#06b6d4" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="label">Students</div>
          </div>

          <div class="role-card" tabindex="0" data-role="company" aria-pressed="false" id="role-company">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M4 21V7l8-4 8 4v14" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round"/>
                <path d="M9 21v-6h6v6" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round"/>
                <path d="M8 10h.01M12 10h.01M16 10h.01" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="label">Companies</div>
          </div>
        </div>

        <!-- Panels -->
        <div class="panel active" data-panel="admin">
          <form method="post" action="">
            <input type="hidden" name="action" value="admin_register" />

            <div class="field">
              <label>Username</label>
              <input type="text" name="admin_username" required />
            </div>

            <div class="field">
              <label>Password</label>
              <input type="password" name="admin_password" required />
            </div>

            <div class="field">
              <label>Confirm Password</label>
              <input type="password" name="admin_password_confirm" required />
            </div>

            <button class="btn" type="submit">Signup</button>
          </form>
        </div>

        <div class="panel" data-panel="student">
          <form method="post" action="">
            <input type="hidden" name="action" value="student_register" />

            <div class="field">
              <label>Student ID</label>
              <input type="text" name="student_id" required />
            </div>

            <div class="field">
              <label>Name</label>
              <input type="text" name="student_name" required />
            </div>

            <div class="field">
              <label>Email</label>
              <input type="email" name="student_email" required />
            </div>

            <div class="field">
              <label>Phone</label>
              <input type="text" name="student_phone" required />
            </div>

            <div class="field">
              <label>Branch</label>
              <input type="text" name="student_branch" required />
            </div>

            <div class="field">
              <label>CGPA</label>
              <input type="number" name="student_cgpa" step="0.01" required />
            </div>

            <div class="field">
              <label>Graduation Year</label>
              <input type="text" name="student_graduation_year" required />
            </div>

            <div class="field">
              <label>Skills (optional)</label>
              <textarea name="student_skills"></textarea>
            </div>

            <div class="field">
              <label>Resume Path (optional)</label>
              <input type="text" name="student_resume_path" placeholder="/uploads/resume.pdf" />
            </div>

            <button class="btn" type="submit">Signup</button>
          </form>
        </div>

        <div class="panel" data-panel="company">
          <form method="post" action="">
            <input type="hidden" name="action" value="company_register" />

            <div class="field">
              <label>Company ID</label>
              <input type="text" name="company_id" required />
            </div>

            <div class="field">
              <label>Company Name</label>
              <input type="text" name="company_name" required />
            </div>

            <div class="field">
              <label>Industry (optional)</label>
              <input type="text" name="company_industry" />
            </div>

            <div class="field">
              <label>Location (optional)</label>
              <input type="text" name="company_location" />
            </div>

            <div class="field">
              <label>Package (LPA)</label>
              <input type="number" name="company_package" step="0.01" required />
            </div>

            <div class="field">
              <label>Eligibility CGPA</label>
              <input type="number" name="company_eligibility_cgpa" step="0.01" required />
            </div>

            <div class="field">
              <label>Job Role (optional)</label>
              <input type="text" name="company_job_role" />
            </div>

            <div class="field">
              <label>Deadline</label>
              <input type="date" name="company_deadline" required />
            </div>

            <button class="btn" type="submit">Signup</button>
          </form>
        </div>
      </div>

      <footer>
        Already have an account? <a href="index.php">Login</a>
      </footer>
    </div>
  </div>

  <script>
    const roleCards = document.querySelectorAll(".role-card");
    const panels = document.querySelectorAll(".panel");

    function setActiveRole(role) {
      roleCards.forEach(card => {
        const isSelected = card.dataset.role === role;
        card.classList.toggle("selected", isSelected);
        card.setAttribute("aria-pressed", isSelected ? "true" : "false");
      });

      panels.forEach(panel => {
        panel.classList.toggle("active", panel.dataset.panel === role);
      });
    }

    roleCards.forEach(card => {
      card.addEventListener("click", () => {
        setActiveRole(card.dataset.role);
      });

      card.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          setActiveRole(card.dataset.role);
        }
      });
    });

    // Default selection
    setActiveRole("admin");
  </script>
</body>
</html>

