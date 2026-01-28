<?php
session_start();
header('Content-Type: application/json');

// No database connection needed for cart operations
// No user authentication required for adding to cart

try {
    // Get the raw POST data
    $rawData = file_get_contents('php://input');
    
    // Parse the data based on content type
    if (strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
        $data = json_decode($rawData, true);
    } else {
        parse_str($rawData, $data);
    }

    // Validate required fields
    if (empty($data['product_id']) || empty($data['name']) || empty($data['price']) || empty($data['image'])) {
        throw new Exception('Missing required product data');
    }

    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $productId = $data['product_id'];
    $quantity = isset($data['quantity']) ? max(1, (int)$data['quantity']) : 1;

    // Add or update item in cart
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'name' => $data['name'],
            'price' => (float)$data['price'],
            'image' => $data['image'],
            'quantity' => $quantity
        ];
    }

    // Calculate total items
    $totalItems = array_sum(array_column($_SESSION['cart'], 'quantity'));

    // Return success response
    echo json_encode([
        'success' => true,
        'cartCount' => $totalItems,
        'message' => 'Product added to cart successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}