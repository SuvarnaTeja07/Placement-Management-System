<?php
// Common HTML header for admin pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Build base URL from filesystem path (so it works under /PMS or any mount path).
$baseUrl = '/placement-management-system';
if (isset($_SERVER['DOCUMENT_ROOT'])) {
    $docRoot = str_replace('\\', '/', (string)$_SERVER['DOCUMENT_ROOT']);
    $dir = str_replace('\\', '/', __DIR__);
    if ($docRoot !== '' && strpos($dir, $docRoot) === 0) {
        $relative = substr($dir, strlen($docRoot)); // e.g. /PMS/includes
        $baseUrl = rtrim(dirname($relative), '/'); // e.g. /PMS
        if ($baseUrl === '') {
            $baseUrl = '/';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Placement Management System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars($baseUrl); ?>/assets/css/style.css">
</head>
<body>
<div class="d-flex" id="wrapper">
