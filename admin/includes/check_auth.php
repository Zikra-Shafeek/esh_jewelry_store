<?php
session_start();

// Check if the user is authenticated
header('Content-Type: application/json');
echo json_encode([
    'authenticated' => isset($_SESSION['user_id'])
]);
?>