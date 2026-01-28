<?php
function getAdminStats($pdo) {
    $stats = [];
    
    // Products count
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $stats['products'] = $stmt->fetchColumn();
    
    // Orders count
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $stats['orders'] = $stmt->fetchColumn();
    
    // Users count
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $stats['users'] = $stmt->fetchColumn();
    
    // Recent orders
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
    $stats['recent_orders'] = $stmt->fetchAll();
    
    return $stats;
}

function uploadProductImage($file) {
    $targetDir = __DIR__ . "/../../images/products/";
    $webPathDir = "images/products/"; // Relative path for HTML use
    $fileName = uniqid() . '-' . basename($file["name"]);
    $targetFile = $targetDir . $fileName;

    // Check if image file is actual image
    $check = getimagesize($file["tmp_name"]);
    if (!$check) {
        return ['error' => 'File is not an image'];
    }

    // Check file size (max 20MB)
    if ($file["size"] > 20000000) {
        return ['error' => 'File is too large'];
    }

    // Allow certain file formats
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        return ['error' => 'Only JPG, JPEG, PNG & GIF files allowed'];
    }

    // Create directory if not exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        return ['success' => true, 'path' => $webPathDir . $fileName];  // This is what gets stored in DB
    } else {
        return ['error' => 'Error uploading file'];
    }
}

?>