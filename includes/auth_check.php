<?php
// Simple authentication guard to protect admin pages.
// Include this file at the top of every protected page.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: /placement-management-system/index.php');
    exit;
}
