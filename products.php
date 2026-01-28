<?php
session_start();
require_once 'admin/includes/config.php';

try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching products: " . $e->getMessage());
}

// Calculate cart count
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .new-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .product-actions {
            position: absolute;
            bottom: -100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: all 0.3s ease;
            z-index: 2;
        }
        .new-product-img:hover .product-actions {
            bottom: 0;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            width: 100%;
        }
        .quantity-selector button {
            width: 30px;
            height: 30px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            margin: 0 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .add-to-cart-btn {
            background-color: var(--main-color);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .add-to-cart-btn:hover {
            background-color: var(--secondary-color);
        }
        .add-to-cart-btn i {
            margin-right: 8px;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 5px;
            color: white;
            z-index: 1000;
            animation: slideIn 0.5s, fadeOut 0.5s 2.5s forwards;
        }
        .success {
            background-color: #4CAF50;
        }
        .error {
            background-color: #f44336;
        }
        @keyframes slideIn {
            from {right: -300px; opacity: 0;}
            to {right: 20px; opacity: 1;}
        }
        @keyframes fadeOut {
            from {opacity: 1;}
            to {opacity: 0;}
        }
    </style>
</head>
<body>
    
    <!-- Header -->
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
                <li><a href="products.php" class="active">Products</a></li>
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

    <!-- Products Section -->
    <section id="new_product">
        <div class="new-product-heading">
            <h2>Our Products</h2>
            <p>Explore our exquisite jewelry collection</p>
        </div>

        <div class="feature-product-container">
            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>No products available at the moment. Please check back later.</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): 
                    $inCart = isset($_SESSION['cart'][$product['id']]) ? $_SESSION['cart'][$product['id']]['quantity'] : 0;
                ?>
                <div class="new-product-box">
                    <div class="new-product-img">
                        <a href="product_detail.php?id=<?= $product['id'] ?>">
                            <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </a>
                        <?php if (strtotime($product['created_at']) > strtotime('-30 days')): ?>
                            <span class="new-badge">New</span>
                        <?php endif; ?>
                        
                        <div class="product-actions">
                            <div class="quantity-selector">
                                <button class="decrement-btn" onclick="changeQuantity('product-<?= $product['id'] ?>', -1)">-</button>
                                <input type="number" id="qty-product-<?= $product['id'] ?>" value="1" min="1" class="quantity-input">
                                <button class="increment-btn" onclick="changeQuantity('product-<?= $product['id'] ?>', 1)">+</button>
                            </div>
                            
                            <button class="add-to-cart-btn" 
                                data-product-id="<?= $product['id'] ?>"
                                data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                data-product-price="<?= $product['price'] ?>"
                                data-product-image="<?= htmlspecialchars($product['image_path']) ?>">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <?= $inCart > 0 ? "($inCart) Add More" : 'Add to Cart' ?>
                            </button>
                        </div>
                    </div>
                    <div class="new-product-text">
                        <a href="product_detail.php?id=<?= $product['id'] ?>" class="new-product-title">
                            <?= htmlspecialchars($product['name']) ?>
                        </a>
                        <span>Rs<?= number_format($product['price'], 2) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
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
        // Quantity selector functions
        function changeQuantity(productId, change) {
            const qtyInput = document.getElementById(`qty-${productId}`);
            let currentQuantity = parseInt(qtyInput.value);
            
            currentQuantity += change;
            if (currentQuantity < 1) {
                currentQuantity = 1;
            }

            qtyInput.value = currentQuantity;
        }

        // Add to cart functionality
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', async function(e) {
                    e.preventDefault();
                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    const productImage = this.getAttribute('data-product-image');
                    const qtyInput = document.getElementById(`qty-product-${productId}`);
                    const quantity = parseInt(qtyInput.value);
                    const button = this;
                    
                    try {
                        // Show loading state
                        button.disabled = true;
                        button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding...';

                        // Send the request
                        const response = await fetch('add_to_cart.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `product_id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&image=${encodeURIComponent(productImage)}&quantity=${quantity}`
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // Update cart count
                            document.querySelectorAll('.nav-cart span').forEach(span => {
                                span.textContent = data.cartCount;
                            });
                            
                            // Update button text
                            const inCart = data.cartCount; // Or you could parse this differently if needed
                            button.innerHTML = `<i class="fa-solid fa-cart-shopping"></i> ${inCart > 0 ? `(${inCart}) Add More` : 'Add to Cart'}`;
                            
                            // Show success message
                            showNotification('Product added to cart!', 'success');
                        } else {
                            showNotification(data.message || 'Error adding to cart', 'error');
                            button.innerHTML = `<i class="fa-solid fa-cart-shopping"></i> Add to Cart`;
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        showNotification('Failed to add to cart. Please try again.', 'error');
                        button.innerHTML = `<i class="fa-solid fa-cart-shopping"></i> Add to Cart`;
                    } finally {
                        button.disabled = false;
                    }
                });
            });

            function showNotification(message, type) {
                const notification = document.createElement('div');
                notification.className = `notification ${type}`;
                notification.textContent = message;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'fadeOut 0.5s forwards';
                    setTimeout(() => notification.remove(), 500);
                }, 2500);
            }
        });
    </script>
</body>
</html>