<?php
require_once __DIR__ . '/includes/config.php';

$email = "admin@esh.com";
$password = "Admin@1234";
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO admin_users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Main Admin', $email, $hashed_password, 'superadmin']);
    echo "Admin created! Email: $email, Password: $password";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}