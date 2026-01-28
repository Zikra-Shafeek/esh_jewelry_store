<?php
require_once __DIR__ . '/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle API check for frontend authentication
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode([
        'authenticated' => isset($_SESSION['user_id']),
        'admin_authenticated' => isset($_SESSION['admin_id'])
    ]);
    exit;
}

// Admin authentication flow
if (strpos($_SERVER['REQUEST_URI'], ADMIN_PATH) === 0) {
    // Redirect to login if not authenticated
    if (!isset($_SESSION['admin_id'])) {
        header("Location: " . ADMIN_PATH . "/login.php");
        exit;
    }

    // Check session timeout
    if (isset($_SESSION['LAST_ACTIVITY']) && 
        (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        header("Location: " . ADMIN_PATH . "/login.php?timeout=1");
        exit;
    }

    // Verify admin still exists in database
    try {
        $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        
        if (!$stmt->fetch()) {
            session_unset();
            session_destroy();
            header("Location: " . ADMIN_PATH . "/login.php?error=invalid_user");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Admin verification error: " . $e->getMessage());
        die("System error. Please try again later.");
    }

    // Update last activity time
    $_SESSION['LAST_ACTIVITY'] = time();

    // Generate CSRF token for forms if not exists
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Role checking function
    function require_admin_role($required_role) {
        if ($_SESSION['admin_role'] !== $required_role) {
            http_response_code(403);
            die("Access Denied: You don't have permission to access this page");
        }
    }
}

// Frontend user authentication check function
function check_user_auth() {
    if (!isset($_SESSION['user_id'])) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'authenticated' => false,
                'redirect' => 'login.php'
            ]);
            exit;
        } else {
            header("Location: login.php");
            exit;
        }
    }
    return true;
}

// Temporary debug (remove in production)
if (isset($_GET['debug_auth'])) {
    echo "<pre>Session Data:\n";
    print_r($_SESSION);
    echo "\nAdmin Path: " . ADMIN_PATH . "\n";
    echo "Request URI: " . $_SERVER['REQUEST_URI'] . "</pre>";
    exit;
}