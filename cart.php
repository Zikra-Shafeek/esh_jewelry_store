<?php
session_start();
require_once 'admin/includes/config.php';
require_once 'admin/includes/Cart.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Calculate total price
$totalPrice = 0;
foreach ($_SESSION['cart'] as $product) {
    $totalPrice += $product['price'] * $product['quantity'];
}

// Remove item if requested
if (isset($_GET['remove'])) {
    $productId = $_GET['remove'];
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        header("Location: cart.php");
        exit;
    }
}

// Update quantities if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['quantity'] as $productId => $quantity) {
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] = max(1, (int)$quantity);
        }
    }
    header("Location: cart.php");
    exit;
}

// Calculate cart count
$cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        .cart-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .cart-title {
            font-size: 2rem;
            color: #333;
        }
        .cart-content {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .cart-items {
            flex: 2;
            min-width: 300px;
        }
        .cart-summary {
            flex: 1;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
        }
        .cart-item {
            display: flex;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }
        .cart-item-details {
            flex-grow: 1;
        }
        .cart-item-title {
            margin: 0 0 10px 0;
            font-size: 1.2rem;
        }
        .cart-item-price {
            color: var(--main-color);
            font-weight: 600;
            margin-bottom: 10px;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            cursor: pointer;
        }
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            margin: 0 5px;
            border: 1px solid #ddd;
        }
        .remove-item {
            color: #ff0000;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .summary-total {
            font-weight: bold;
            font-size: 1.1rem;
        }
        .cart-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        .update-btn, .checkout-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        .update-btn {
            background: #f0f0f0;
        }
        .checkout-btn {
            background: var(--main-color);
            color: white;
        }
        .empty-cart {
            text-align: center;
            padding: 50px 0;
            width: 100%;
        }
        .empty-cart i {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 20px;
        }
        .empty-cart p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .btn-primary {
            display: inline-block;
            padding: 10px 20px;
            background: var(--main-color);
            color: white;
            text-decoration: none;
            border-radius: 4px;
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
                    <span><?= $cartCount ?></span>
                </a>
            </div>
        </nav>
    </header>

    <main class="cart-container">
        <div class="cart-header">
            <h1 class="cart-title">Your Shopping Cart</h1>
        </div>

        <div id="cart-content">
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <p>Your cart is empty</p>
                    <a href="products.php" class="btn-primary">Continue Shopping</a>
                </div>
            <?php else: ?>
                <form method="POST" action="cart.php">
                    <div class="cart-content">
                        <div class="cart-items">
                            <?php foreach ($_SESSION['cart'] as $productId => $item): ?>
                                <div class="cart-item" data-id="<?= $productId ?>">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
                                    <div class="cart-item-details">
                                        <h3 class="cart-item-title"><?= htmlspecialchars($item['name']) ?></h3>
                                        <p class="cart-item-price">Rs<?= number_format($item['price'], 2) ?></p>
                                        <div class="quantity-control">
                                            <button type="button" class="quantity-btn minus" onclick="updateQuantity(<?= $productId ?>, -1)">-</button>
                                            <input type="number" name="quantity[<?= $productId ?>]" class="quantity-input" 
                                                   value="<?= $item['quantity'] ?>" min="1">
                                            <button type="button" class="quantity-btn plus" onclick="updateQuantity(<?= $productId ?>, 1)">+</button>
                                        </div>
                                        <a href="cart.php?remove=<?= $productId ?>" class="remove-item">Remove</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="cart-summary">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>Rs<?= number_format($totalPrice, 2) ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>Free</span>
                            </div>
                            <div class="summary-row summary-total">
                                <span>Total</span>
                                <span>Rs<?= number_format($totalPrice, 2) ?></span>
                            </div>
                            <div class="cart-actions">
                                <button type="button" class="update-btn" onclick="window.location.href='products.php'">Update Cart</button>

                                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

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

    <script>
    function updateQuantity(productId, change) {
        const input = document.querySelector(`input[name="quantity[${productId}]"]`);
        let newValue = parseInt(input.value) + change;
        newValue = Math.max(1, newValue);
        input.value = newValue;
    }
    </script>
</body>
</html>