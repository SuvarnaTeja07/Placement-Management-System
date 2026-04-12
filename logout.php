<?php
// Destroy admin session and redirect to login page.
session_start();
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
