<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verify admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: " .ADMIN_PATH. "/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Excellent Silver House</title>
    <link rel="stylesheet" href="<?= ADMIN_PATH ?>/css/admin.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="header-content">
            <h1>Excellent Silver House Admin</h1>
            <nav class="admin-nav">
                <div class="admin-user">
                    <span class="admin-name">
                        <i class="fas fa-user-circle"></i>
                        <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
                    </span>
                    <div class="admin-dropdown">
                       
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <main class="admin-content">