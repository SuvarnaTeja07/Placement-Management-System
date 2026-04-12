<?php
// Placement Management System - landing login (Admin/Students/Companies)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/config/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string)($_POST['action'] ?? ''));

    if ($action === 'admin_login') {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = trim((string)($_POST['password'] ?? ''));

        if ($username === '' || $password === '') {
            $error = 'Please enter username and password.';
        } else {
            $stmt = $mysqli->prepare('SELECT id, username, password FROM admin WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = (int)$row['id'];
                    $_SESSION['admin_username'] = (string)$row['username'];
                    header('Location: dashboard.php');
                    exit;
                }
            }

            $error = 'Invalid username or password.';
            $stmt->close();
        }
    }

    if ($action === 'student_login') {
        $student_login_id = trim((string)($_POST['student_login_id'] ?? ''));
        $student_login_email = trim((string)($_POST['student_login_email'] ?? ''));

        if ($student_login_id === '' || $student_login_email === '') {
            $error = 'Please enter student ID and email.';
        } else {
            $stmt = $mysqli->prepare('SELECT id, student_id, name FROM students WHERE student_id = ? AND email = ? LIMIT 1');
            $stmt->bind_param('ss', $student_login_id, $student_login_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $_SESSION['student_logged_in'] = true;
                $_SESSION['student_db_id'] = (int)$row['id'];
                $_SESSION['student_student_id'] = (string)$row['student_id'];
                $_SESSION['student_name'] = (string)$row['name'];
                header('Location: students/portal.php');
                exit;
            }

            $error = 'Invalid student credentials.';
            $stmt->close();
        }
    }

    if ($action === 'company_login') {
        $company_login_id = trim((string)($_POST['company_login_id'] ?? ''));
        $company_login_name = trim((string)($_POST['company_login_name'] ?? ''));

        if ($company_login_id === '' || $company_login_name === '') {
            $error = 'Please enter company ID and company name.';
        } else {
            $stmt = $mysqli->prepare('SELECT id, company_id, company_name FROM companies WHERE company_id = ? AND company_name = ? LIMIT 1');
            $stmt->bind_param('ss', $company_login_id, $company_login_name);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $_SESSION['company_logged_in'] = true;
                $_SESSION['company_db_id'] = (int)$row['id'];
                $_SESSION['company_company_id'] = (string)$row['company_id'];
                $_SESSION['company_name'] = (string)$row['company_name'];
                header('Location: companies/portal.php');
                exit;
            }

            $error = 'Invalid company credentials.';
            $stmt->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Placement Management System - Login</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --bg1:#ffffff;
      --bg2:#e8f4ff;
      --bg-photo: url("assets/images/images.jpeg");
      --primary:#2563eb;      /* blue */
      --primary2:#38bdf8;     /* sky */
      --text:#0f172a;
      --muted:#64748b;
      --card-border: rgba(37, 99, 235, 0.22);
      --card-bg: rgba(255,255,255,0.9);
      --shadow: 0 18px 50px rgba(2, 132, 199, 0.14);
      --shadow-soft: 0 10px 26px rgba(2, 132, 199, 0.10);
      --ring: rgba(37, 99, 235, 0.18);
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
      background-color: #0b1220;
      background-image:
        linear-gradient(135deg, rgba(15,23,42,0.75) 0%, rgba(2,132,199,0.35) 100%),
        var(--bg-photo);
      background-size: cover, cover;
      background-position: center, center;
      background-repeat: no-repeat, no-repeat;
    }

    .container{
      width: 100%;
      max-width: 920px;
      display: flex;
      justify-content: center;
    }

    .login-shell{
      width: 100%;
      max-width: 560px;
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

    /* Selected state */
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

    /* Form */
    form{
      margin-top: 10px;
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

    input{
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid rgba(15, 23, 42, 0.14);
      outline: none;
      font-size: 14px;
      background: rgba(255,255,255,0.9);
      transition: box-shadow .16s ease, border-color .16s ease, transform .08s ease;
    }

    input:focus{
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

    .btn:active{
      transform: translateY(-1px);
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

    /* Hidden input (optional) */
    .sr-only{
      position:absolute;
      width:1px;height:1px;
      padding:0;margin:-1px;
      overflow:hidden;clip:rect(0,0,0,0);
      border:0;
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
          <div class="role-card" tabindex="0" data-role="admin" aria-pressed="false">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <!-- Shield icon -->
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M12 2l8 4v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z" stroke="#2563eb" stroke-width="2" stroke-linejoin="round"/>
                <path d="M9.5 12l1.8 1.8L15.5 9.6" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div class="label">Admin</div>
          </div>

          <div class="role-card" tabindex="0" data-role="student" aria-pressed="false">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <!-- Graduation cap icon -->
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M3 8l9-4 9 4-9 4-9-4z" stroke="#06b6d4" stroke-width="2" stroke-linejoin="round"/>
                <path d="M7 10v6c0 1 2 3 5 3s5-2 5-3v-6" stroke="#06b6d4" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="label">Students</div>
          </div>

          <div class="role-card" tabindex="0" data-role="company" aria-pressed="false">
            <div class="check">✓</div>
            <div class="icon" aria-hidden="true">
              <!-- Building icon -->
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M4 21V7l8-4 8 4v14" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round"/>
                <path d="M9 21v-6h6v6" stroke="#f59e0b" stroke-width="2" stroke-linejoin="round"/>
                <path d="M8 10h.01M12 10h.01M16 10h.01" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <div class="label">Companies</div>
          </div>
        </div>

        <form id="loginForm" method="post" action="" autocomplete="off">
          <input id="actionInput" class="sr-only" type="hidden" name="action" value="" />

          <!-- Student login fields (no password in DB; authenticated by ID + email) -->
          <input id="studentLoginIdInput" type="hidden" name="student_login_id" value="" />
          <input id="studentLoginEmailInput" type="hidden" name="student_login_email" value="" />

          <!-- Company login fields (no password in DB; authenticated by ID + company name) -->
          <input id="companyLoginIdInput" type="hidden" name="company_login_id" value="" />
          <input id="companyLoginNameInput" type="hidden" name="company_login_name" value="" />

          <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" placeholder="Enter your username" required />
          </div>

          <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Enter your password" required />
          </div>

          <button class="btn" type="submit">Login</button>
        </form>
      </div>

      <footer>
        No account? <a href="signup.php">Signup</a>
      </footer>
    </div>
  </div>

  <script>
    const roleCards = document.querySelectorAll(".role-card");
    const loginForm = document.getElementById("loginForm");

    const actionInput = document.getElementById("actionInput");
    const studentLoginIdInput = document.getElementById("studentLoginIdInput");
    const studentLoginEmailInput = document.getElementById("studentLoginEmailInput");
    const companyLoginIdInput = document.getElementById("companyLoginIdInput");
    const companyLoginNameInput = document.getElementById("companyLoginNameInput");

    const usernameEl = document.getElementById("username");
    const passwordEl = document.getElementById("password");
    const usernameLabelEl = document.querySelector('label[for="username"]');
    const passwordLabelEl = document.querySelector('label[for="password"]');

    let selectedRole = null; // "admin" | "student" | "company"

    function configureRoleUI(role) {
      if (role === "admin") {
        usernameLabelEl.textContent = "Username";
        passwordLabelEl.textContent = "Password";
        passwordEl.type = "password";
        passwordEl.placeholder = "Enter your password";
        actionInput.value = "admin_login";
        return;
      }

      if (role === "student") {
        usernameLabelEl.textContent = "Student ID";
        passwordLabelEl.textContent = "Email";
        passwordEl.type = "email";
        passwordEl.placeholder = "Enter your email";
        actionInput.value = "student_login";
        return;
      }

      if (role === "company") {
        usernameLabelEl.textContent = "Company ID";
        passwordLabelEl.textContent = "Company Name";
        passwordEl.type = "text";
        passwordEl.placeholder = "Enter company name";
        actionInput.value = "company_login";
      }
    }

    function setSelectedRole(role) {
      selectedRole = role;

      roleCards.forEach(card => {
        const isSelected = card.dataset.role === role;
        card.classList.toggle("selected", isSelected);
        card.setAttribute("aria-pressed", isSelected ? "true" : "false");
      });

      configureRoleUI(role);
    }

    roleCards.forEach(card => {
      card.addEventListener("click", () => {
        setSelectedRole(card.dataset.role);
        console.log("Selected role:", selectedRole);
      });

      // Keyboard accessibility (Enter/Space)
      card.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();
          setSelectedRole(card.dataset.role);
          console.log("Selected role:", selectedRole);
        }
      });
    });

    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();

      if (!selectedRole) {
        alert("Please select a role first (Admin, Students, or Companies).");
        return;
      }

      const username = (usernameEl.value || "").trim();
      const passwordOrOther = (passwordEl.value || "").trim();

      if (!username) {
        alert("Please enter your username (or ID).");
        return;
      }
      if (!passwordOrOther) {
        alert("Please enter your password (or email/company name).");
        return;
      }

      // Required requirement
      console.log("Login clicked -> role:", selectedRole, "username:", username);

      if (selectedRole === "student") {
        studentLoginIdInput.value = username;
        studentLoginEmailInput.value = passwordOrOther;
      }

      if (selectedRole === "company") {
        companyLoginIdInput.value = username;
        companyLoginNameInput.value = passwordOrOther;
      }

      // Admin login uses visible field names: username/password
      loginForm.submit();
    });
  </script>
</body>
</html>

