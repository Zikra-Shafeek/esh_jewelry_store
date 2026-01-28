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
    <title>About Us & Testimonials - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
   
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
                <li><a href="products.php">Products</a></li>
                <li><a href="testimonials.php" class="active">Testimonials</a></li>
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

 <!-- Page Hero -->
 <section class="page-hero">
    <div class="page-hero-content">
        <h1>Our Story & Customer Love</h1>
        <p>Discover the journey of Excellent Silver House and what our customers say about us</p>
    </div>
</section>

<!-- About Us Section -->
<section class="about-section">
    <div class="about-image">
        <img src="images/about-image.jpg" alt="Our Jewelry Collection">
    </div>
    <div class="about-content">
        <h2>Our Jewelry Story</h2>
        <p>Since 2005, Excellent Silver House has been a trusted name in quality jewelry in Sri Lanka. What began as a small local shop has grown into a thriving business, especially after expanding our online presence post-COVID to serve customers nationwide.</p>
        <p>We specialize in exquisite gold-plated and fancy gold jewelry, directly imported from India's finest manufacturers. Each piece in our collection is carefully selected for its craftsmanship, quality, and timeless appeal.</p>
        <p>Our commitment to authenticity and customer satisfaction has made us a favorite among jewelry lovers who appreciate both traditional designs and contemporary styles at accessible prices.</p>
        
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <h3>Authentic Imports</h3>
                <p>Directly sourced from India's premier jewelry manufacturers</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Quality Guarantee</h3>
                <p>Every piece meets our strict quality standards</p>
            </div>
            
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Islandwide Delivery</h3>
                <p>Reliable shipping across Sri Lanka</p>
            </div>
        </div>
    </div>
</section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Hear from those who have experienced the Excellent Silver House</p>
        </div>
        
        <div class="client-box-container">
            <div class="swiper mySwiperTestimonials">
                <div class="swiper-wrapper">
                    <!-- Testimonial Slides -->
                    <div class="swiper-slide">
                        <div class="client-box">
                            <div class="client-profile">
                                <img src="images/t1.jpg" alt="Aisha Patel">
                                <div class="profile-text">
                                    <strong>Aisha Patel</strong>
                                    <span>Client</span>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>Absolutely stunning! The gold-plated ring looks so elegant and luxurious. Perfect for both casual and formal occasions. Highly recommend!</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="client-box">
                            <div class="client-profile">
                                <img src="images/t1.jpg" alt="James O'Connor">
                                <div class="profile-text">
                                    <strong>James O'Connor</strong>
                                    <span>Client</span>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>Great quality and stunning craftsmanship. The gold plating is flawless, and it feels so premium. Highly recommend!</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="client-box">
                            <div class="client-profile">
                                <img src="images/t1.jpg" alt="Sophia Martinez">
                                <div class="profile-text">
                                    <strong>Sophia Martinez</strong>
                                    <span>Client</span>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>A perfect blend of style and affordability. The gold finish adds a touch of class, and it's versatile enough to wear daily or for special events</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="client-box">
                            <div class="client-profile">
                                <img src="images/t1.jpg" alt="Rajesh Kumar">
                                <div class="profile-text">
                                    <strong>Rajesh Kumar</strong>
                                    <span>Client</span>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>Those earrings are exquisite! The gold-plated finish and detailed design make them look expensive. They're comfortable to wear all day too!</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="client-box">
                            <div class="client-profile">
                                <img src="images/t1.jpg" alt="Emily Carter">
                                <div class="profile-text">
                                    <strong>Emily Carter</strong>
                                    <span>Client</span>
                                </div>
                            </div>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                            <p>This hairpiece is gorgeous! The gold plating adds a touch of sophistication, and it stays securely in place. Perfect for weddings or parties.</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <!-- Footer ------------>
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
                <strong>Main Link's</strong>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="contact.php">Contact us</a></li>
                </ul>
            </div>

            
        </div>

        <div class="footer-bottom">
            <span class="footer-owner">Made by Excellent Silver House (ESH)</span>
            <span class="copyright">&copy; 2025 ESH. All rights reserved.</span>
        </div>
    </footer>

    <!-- Swiper JS---------->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiperTestimonials", {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 20,
                },
            },
        });
    </script>
</body>
</html>