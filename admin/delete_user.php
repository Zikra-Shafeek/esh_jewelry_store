<?php
// delete_user.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    try {
        // Connect to database - include the database name after host
        $pdo = new PDO('mysql:host=localhost;dbname=eshweb', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_POST['user_id']]);
        
        // Redirect back to referring page
        header("Location: ".$_SERVER['HTTP_REFERER']);
        exit;
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}

// If not a POST request, redirect to home
header("Location: index.php");
exit;