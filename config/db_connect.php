<?php
// Database connection using MySQLi
// Update credentials if your XAMPP/MySQL setup differs.

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'placement_system';

// Connect to MySQL, then ensure the database exists.
// This prevents HTTP 500 if the DB was not created yet.
$mysqli = new mysqli($db_host, $db_user, $db_pass);

if ($mysqli->connect_errno) {
    die('Database connection failed (server): ' . $mysqli->connect_error);
}

// Create DB if missing (requires sufficient privileges; root typically has it).
$mysqli->query("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

if (!$mysqli->select_db($db_name)) {
    die('Database connection failed (select_db): ' . $mysqli->error . ' (DB: ' . $db_name . ')');
}

// Set charset to UTF-8
$mysqli->set_charset('utf8mb4');
