<?php
// Database Configuration
$host = 'localhost';
$dbname = 'eshweb'; // Your database name
$username = 'root';
$password = '';
$charset = 'utf8mb4';

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);



// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Create PDO connection with improved DSN string
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, $username, $password, $options);
    
} catch (PDOException $e) {
    // Improved error handling
    error_log("Database connection error [" . date('Y-m-d H:i:s') . "]: " . $e->getMessage());
    
    // User-friendly message with debugging info (remove in production)
    $debugMessage = "Connection error. Please try again later.";
    if (ini_get('display_errors')) {
        $debugMessage .= " [Debug: " . $e->getMessage() . "]";
    }
    die($debugMessage);
}

// Admin configuration
define('ADMIN_PATH', '/WAD_ESH_backend/admin');
define('LOGIN_ATTEMPTS_LIMIT', 5);
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds

// Verify database connection (optional debugging)
function verifyDatabaseConnection() {
    global $pdo;
    try {
        $pdo->query("SELECT 1");
    } catch (PDOException $e) {
        error_log("Database verification failed: " . $e->getMessage());
        return false;
    }
    return true;
}