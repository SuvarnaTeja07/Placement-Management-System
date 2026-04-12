<?php
// Company authentication guard to protect company portal pages.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['company_logged_in']) || $_SESSION['company_logged_in'] !== true) {
    $baseDir = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    header('Location: ' . $baseDir . '/index.php?error=' . urlencode('Please login as Company first.'));
    exit;
}

