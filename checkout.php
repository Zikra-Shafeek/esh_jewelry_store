<?php
session_start();
require_once 'admin/includes/config.php';

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=checkout.php');
    exit();
}

$userId = $_SESSION['user_id'];
$totalPrice = 0;
foreach ($_SESSION['cart'] as $product) {
    $totalPrice += $product['price'] * $product['quantity'];
}

// Process checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    
    // Required fields validation
    $requiredFields = [
        'name' => 'Full Name',
        'email' => 'Email',
        'address' => 'Address',
        'city' => 'City',
        'zip' => 'ZIP Code',
        'country' => 'Country',
        'payment_method' => 'Payment Method'
    ];
    
    foreach ($requiredFields as $field => $name) {
        if (empty($_POST[$field] ?? '')) {
            $errors[] = "$name is required";
        }
    }

    // Email validation
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address format";
    }

    // Payment method validation
    if (!empty($_POST['payment_method']) && !in_array($_POST['payment_method'], ['cash', 'credit_card'])) {
        $errors[] = "Invalid payment method selected";
    }

    // Credit card validation (if payment method is credit card)
    if (($_POST['payment_method'] ?? '') === 'credit_card') {
        $cardRequiredFields = [
            'card_number' => 'Card Number',
            'card_name' => 'Name on Card',
            'card_expiry' => 'Expiry Date',
            'card_cvv' => 'CVV'
        ];
        
        foreach ($cardRequiredFields as $field => $name) {
            if (empty($_POST[$field] ?? '')) {
                $errors[] = "Credit card $name is required";
            }
        }

        // Validate card number format
        if (!empty($_POST['card_number'])) {
            $cardNumber = str_replace(' ', '', $_POST['card_number']);
            if (!preg_match('/^\d{16}$/', $cardNumber)) {
                $errors[] = "Card number must be 16 digits";
            }
        }

        // Validate expiry date format
        if (!empty($_POST['card_expiry']) && !preg_match('/^\d{2}\/\d{2}$/', $_POST['card_expiry'])) {
            $errors[] = "Expiry date must be in MM/YY format";
        }

        // Validate CVV format
        if (!empty($_POST['card_cvv']) && !preg_match('/^\d{3,4}$/', $_POST['card_cvv'])) {
            $errors[] = "CVV must be 3 or 4 digits";
        }
    }

    // If no errors, process the order
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Insert order into database
            $stmt = $pdo->prepare("INSERT INTO orders (
                user_id, total, status, created_at,
                customer_name, customer_email, customer_phone,
                customer_address, customer_city, customer_zip,
                customer_country, payment_method
            ) VALUES (?, ?, 'pending', NOW(), ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $userId,
                $totalPrice,
                $_POST['name'],
                $_POST['email'],
                $_POST['phone'] ?? null,
                $_POST['address'],
                $_POST['city'],
                $_POST['zip'],
                $_POST['country'],
                $_POST['payment_method']
            ]);

            $orderId = $pdo->lastInsertId();

            // Insert order items
            $stmt = $pdo->prepare("INSERT INTO order_items (
                order_id, product_id, quantity, price
            ) VALUES (?, ?, ?, ?)");

            foreach ($_SESSION['cart'] as $productId => $product) {
                $stmt->execute([
                    $orderId,
                    $productId,
                    $product['quantity'],
                    $product['price']
                ]);
            }

            $pdo->commit();
            
            // Clear cart and show success
            unset($_SESSION['cart']);
            $orderSuccess = true;

        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = "Error processing your order: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: flex;
            gap: 30px;
        }
        .checkout-form {
            flex: 2;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .order-summary {
            flex: 1;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .form-section h3 {
            margin-bottom: 20px;
            color: #333;
            font-size: 1.2rem;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .payment-method {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .payment-method input {
            margin-right: 15px;
        }
        .payment-method i {
            font-size: 1.5rem;
            margin-right: 15px;
            color: var(--main-color);
        }
        .payment-method:hover {
            border-color: var(--main-color);
        }
        .payment-method.active {
            border-color: var(--main-color);
            background-color: rgba(212, 175, 55, 0.1);
        }
        .credit-card-form {
            margin-top: 20px;
            display: none;
        }
        .credit-card-form.active {
            display: block;
        }
        .complete-order-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--main-color);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .complete-order-btn:hover {
            background-color: var(--secondary-color);
        }
        .order-items {
            margin-bottom: 20px;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .order-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 600;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .success-message {
            text-align: center;
            padding: 50px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .success-message i {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .success-message h2 {
            margin-bottom: 15px;
            color: #333;
        }
        .continue-shopping-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: var(--main-color);
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .continue-shopping-btn:hover {
            background-color: var(--secondary-color);
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <header id="header">
        <div class="header-top-bar">
            <span>Welcome to Excellent Silver House</span>
        </div>
        <nav class="navigation">
            <a href="index.php" class="logo">
                <img src="images/logo.jpg" alt="logo">
            </a>
            <input type="checkbox" class="menu-btn" id="menu-btn"/>
            <label for="menu-btn" class="menu-icon">
                <span class="nav-icon"></span>
            </label>
            <ul class="menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="testimonials.php">Testimonials</a></li>
                <li><a href="contact.php">Contact us</a></li>
            </ul>
            <div class="right-nav">
                <a href="login.php" class="nav-user">
                    <i class="fa-regular fa-user"></i>
                </a>
                <a href="cart.php" class="nav-cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span><?= array_sum(array_column($_SESSION['cart'] ?? [], 'quantity')) ?></span>
                </a>
            </div>
        </nav>
    </header>

    <?php if (isset($orderSuccess) && $orderSuccess): ?>
        <div class="checkout-container">
            <div class="success-message">
                <i class="fas fa-check-circle"></i>
                <h2>Order Placed Successfully!</h2>
                <p>Thank you for your purchase. Your order has been received and is being processed.</p>
                <p>We've sent a confirmation email to <?php echo htmlspecialchars($_POST['email']); ?></p>
                <a href="products.php" class="continue-shopping-btn">Continue Shopping</a>
            </div>
        </div>
    <?php else: ?>
        <div class="checkout-container">
            <div class="checkout-form">
                <h2>Checkout</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert error">
                        <?php foreach ($errors as $error): ?>
                            <p><?php echo $error; ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="checkout.php" id="checkoutForm">
                    <!-- Contact Information -->
                    <div class="form-section">
                        <h3>Contact Information</h3>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                    </div>
                    
                    <!-- Shipping Address -->
                    <div class="form-section">
                        <h3>Shipping Address</h3>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" required 
                                   value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="address2">Apartment, suite, etc. (optional)</label>
                            <input type="text" id="address2" name="address2" 
                                   value="<?php echo isset($_POST['address2']) ? htmlspecialchars($_POST['address2']) : ''; ?>">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" required 
                                       value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="zip">ZIP/Postal Code</label>
                                <input type="text" id="zip" name="zip" required 
                                       value="<?php echo isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : ''; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <select id="country" name="country" required>
                                <option value="">Select Country</option>
                                <option value="Sri Lanka" <?php echo (isset($_POST['country']) && $_POST['country'] === 'Sri Lanka') ? 'selected' : ''; ?>>Sri Lanka</option>
                                <option value="India" <?php echo (isset($_POST['country']) && $_POST['country'] === 'India') ? 'selected' : ''; ?>>India</option>
                                <option value="USA" <?php echo (isset($_POST['country']) && $_POST['country'] === 'USA') ? 'selected' : ''; ?>>United States</option>
                                <option value="UK" <?php echo (isset($_POST['country']) && $_POST['country'] === 'UK') ? 'selected' : ''; ?>>United Kingdom</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="form-section">
                        <h3>Payment Method</h3>
                        <div class="payment-methods">
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="credit_card" required <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'credit_card') ? 'checked' : ''; ?>>
                                <i class="fas fa-credit-card"></i>
                                <div class="payment-details">
                                    <h4>Credit Card</h4>
                                    <p>Pay with Visa, Mastercard, or other credit card</p>
                                </div>
                            </label>
                            
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="cash" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'cash') ? 'checked' : ''; ?>>
                                <i class="fas fa-money-bill-wave"></i>
                                <div class="payment-details">
                                    <h4>Cash on Delivery</h4>
                                    <p>Pay with cash when you receive your order</p>
                                </div>
                            </label>
                        </div>
                        
                        <!-- Credit Card Form -->
                        <div class="credit-card-form" id="creditCardForm">                  
                            <div class="form-group">
                                <label for="card_number">Card Number</label>
                                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>
                            
                            <div class="form-group">
                                <label for="card_name">Name on Card</label>
                                <input type="text" id="card_name" name="card_name" placeholder="John Doe">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="card_expiry">Expiry Date</label>
                                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label for="card_cvv">CVV</label>
                                    <input type="text" id="card_cvv" name="card_cvv" placeholder="123" maxlength="4">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="complete-order-btn">Complete Order</button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Order Summary</h2>
                <div class="order-items">
                    <?php foreach ($_SESSION['cart'] as $productId => $product): ?>
                        <div class="order-item">
                            <span class="item-name"><?php echo htmlspecialchars($product['name']); ?></span>
                            <span class="item-price">Rs<?php echo number_format($product['price'], 2); ?></span>
                            <span class="item-quantity">x<?php echo $product['quantity']; ?></span>
                            <span class="item-subtotal">Rs<?php echo number_format($product['price'] * $product['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-total">
                    <strong>Total:</strong> 
                    <span class="total-price">Rs<?php echo number_format($totalPrice, 2); ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <footer>
        <div class="footer-container">
            <div class="footer-company-box">
                <a href="index.php" class="logo">
                    <img src="images/logo.jpg" alt="logo"/>
                </a>
                <p>Timeless Elegance, Crafted for You.</p>
                <div class="footer-social">
                    <a href="https://web.facebook.com/excellent.silverhouse/">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/excellent_silver_house/">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>
            <div class="footer-link-box">
                <strong>Main Links</strong>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="testimonials.php">Reviews</a></li>
                    <li><a href="contact.php">Contact us</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-owner">Made by Excellent Silver House (ESH)</span>
            <span class="copyright">&copy; 2025 ESH. All rights reserved.</span>
        </div>
    </footer>

    <script src="checkout.js"></script>
</body>
</html>