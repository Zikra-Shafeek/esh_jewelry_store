<?php
// Add this at the very top of index.php (before any HTML output)
session_start();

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
    <title>Contact Us - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
</head>

<body>
  <!--==Header=======================================-->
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
                <li><a href="index.php" >Home</a></li>
                <li><a href="products.php" >Products</a></li>
                <li><a href="testimonials.php">Testimonials</a></li>
                <li><a href="contact.php" class="active">Contact us</a></li>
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
<!-- Minimal Contact Content -->
<main class="contact-container">
    <h1 class="contact-title">How Can We Help?</h1>
    <p class="contact-subtitle">Choose your preferred way to get in touch with us</p>
    
    <div class="contact-methods">
        <!-- Email Card -->
        <div class="contact-card">
            <div class="contact-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h3>Email Us</h3>
            <p>Send us an email and we'll respond within 24 hours</p>
            <a href="mailto:shafeek121@gmail.com" class="contact-btn">Send Email</a>
        </div>
        
        <!-- WhatsApp Card -->
        <div class="contact-card">
            <div class="contact-icon">
                <i class="fab fa-whatsapp"></i>
            </div>
            <h3>WhatsApp</h3>
            <p>Chat with us directly on WhatsApp for instant support</p>
            <a href="https://wa.me/94772263773?text=Hello%20Excellent%20Silver%20House" class="contact-btn">Start Chat</a>
        </div>
    </div>
</main>

<!--==Footer=========================================-->
<footer>
    <div class="footer-container">

        <!--**company-box***-->
        <div class="footer-company-box">
            <!--logo-->
            <a href="index.php" class="logo">
                <img src="images/logo.jpg" alt="logo"/>
            </a>
            <!--details-->
            <p>Timeless Elegance, Crafted for You.</p>
            <!--Social-->
            <div class="footer-social">
                <a href="https://web.facebook.com/excellent.silverhouse/" class="nav-user">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
            
                <a href="https://www.instagram.com/excellent_silver_house/" class="nav-user">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>

        <!--link-box-->
        <div class="footer-link-box">
            <strong>Main Link's</strong>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Product</a></li>
                <li><a href="testimonials.php">Reviews</a></li>
                <li><a href="contact.php">Contact us</a></li>
            </ul>
        </div>
    </div>

    <!--**bottom****************-->
    <div class="footer-bottom">
        <span class="footer-owner">Made by Excellent Silver House (ESH)</span>
        <span class="copyright">&copy; 2025 ESH. All rights reserved.</span>
    </div>
</footer>

</body>
</html>