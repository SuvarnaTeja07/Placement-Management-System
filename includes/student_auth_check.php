<?php
// Student authentication guard to protect student portal pages.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    $baseDir = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    header('Location: ' . $baseDir . '/index.php?error=' . urlencode('Please login as Student first.'));
    exit;
}

