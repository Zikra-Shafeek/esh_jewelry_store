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
    <!--==Title-====-->
    <title>Jewelry Store</title>
    <!--===CSS=======-->
    <link rel="stylesheet" href="style/style.css">
    <!--fav -icon=======-->
    <link rel="'shortcut icon" href="images/logo.jpg">
    <!--import-fonts========-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

 <!--fontawesome for icons-->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<!--Swipper-Slider css==============-->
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php" >Products</a></li>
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

    <!--====MainBanner=================================-->
    <section id="main.banner">
        <div class="main-banner-box">
            <!--img-->
            <img src="images/Banner_1.jpg" alt="Banner"/>
            <!--text-->
            <div class="main-banner-text">
                <h1>Family Jewelry Collection</h1>
                <p>Necklaces, Bangles, Earings, hair Ornaments</p>
                <button class="shop-now-btn" onclick="window.location.href='products.html'">
                    Shop Now
                </button>
            </div>
        </div>
    </section>

    <!--==Service-Info=================================-->
    <section class="What-we-provide">
        <!--**box*****-->
        <div class="w-info-box">
            <!--icon-->
            <div class="w-info-icon">
                <i class="fa-solid fa-plane"></i>
            </div>
            <!--text-->
            <div class="w-info-text">
                <strong>Free Shipping</strong>
                <p> Enjoy hassle-free delivery at no extra cost.</p>
            </div>
        </div>

        <!--**box*****-->
        <div class="w-info-box">
            <!--icon-->
            <div class="w-info-icon">
                <i class="fa-regular fa-comments"></i>
            </div>
            <!--text-->
            <div class="w-info-text">
                <strong>Support 24/7</strong>
                <p> Our team is here to assist you anytime, day or night</p>
            </div>
        </div>

        <!--**box*****-->
        <div class="w-info-box">
            <!--icon-->
            <div class="w-info-icon">
                <i class="fa-regular fa-credit-card"></i>
            </div>
            <!--text-->
            <div class="w-info-text">
                <strong>100% payment secure</strong>
                <p> Shop with confidence using our secure payment options</p>
            </div>
        </div>
    </section>

     <!--product-grid==============================-->
     <section class="product-grid-half">
        <!--**box*****-->
        <div class="product-grid-box product-grid-box1">
            <!--img-->
            <img src="images/box1.jpg" alt="product">
            <!--text-->
            <div class="product-grid-text">
                <span>Beautiful</span>
                <strong>Derena earing</strong>
                <a href="#">Shop Now</a>
            </div>
        </div>

        <!--**box*****-->
        <div class="product-grid-box product-grid-box2">
            <!--img-->
            <img src="images/box2.jpg" alt="product">
            <!--text-->
            <div class="product-grid-text">
                <span>Elegant</span>
                <strong>Tulip Bangle</strong>
                <a href="#">Shop Now</a>
            </div>
        </div>

         <!--**box*****-->
         <div class="product-grid-box product-grid-box3">
            <!--img-->
            <img src="images/box3.jpg" alt="product">
            <!--text-->
            <div class="product-grid-text">
                <span>Beautiful</span>
                <strong>Wedding earing</strong>
                <a href="#">Shop Now</a>
            </div>
        </div>
    </section>

    <!--==new-product===============================-->
    <section id="new_product">

        <!--**heading**********-->
        <div class="new-product-heading">
            <h2>Our Products</h2>
            <p>Add our producs to weekly lineup</p>
        </div>

        <div class="new-product-container">


             <!-- Swiper -->
            <div class="swiper mySwiperNewProduct">
                <div class="swiper-wrapper">
                    <!--Slide1-->
                    <div class="swiper-slide">
                        
            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-1.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Ring for woman</a>
                    <span>Rs500.00</span>
                </div>
            </div><!--box-end-->
                    </div><!--slide-end-->

                    <!--Slide2-->
                         <div class="swiper-slide">
                        
                            <!--**box*****-->
                            <div class="new-product-box">
                                <!--img-->
                                <a href="#" class="new-product-img">
                                    <img src="images/product-2.jpg" alt="product"/>
                                    <span>New</span>
                                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                                </a>
                                <!--text-->
                                <div class="new-product-text">
                                    <a href="#" class="new-product-title">Diana earing & pendant</a>
                                    <span>Rs1000.00</span>
                                </div>
                            </div><!--box-end-->
                    </div><!--slide-end-->

                    <!--Slide3-->
                    <div class="swiper-slide">
                        
                        <!--**box*****-->
                        <div class="new-product-box">
                            <!--img-->
                            <a href="#" class="new-product-img">
                                <img src="images/product-3.jpg" alt="product"/>
                                <span>New</span>
                                <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                            </a>
                            <!--text-->
                            <div class="new-product-text">
                                <a href="#" class="new-product-title">Silver nalal theli</a>
                                <span>Rs750.00</span>
                            </div>
                        </div><!--box-end-->
                    </div><!--slide-end-->

                    <!--Slide4-->
                         <div class="swiper-slide">
                        
                            <!--**box*****-->
                            <div class="new-product-box">
                                <!--img-->
                                <a href="#" class="new-product-img">
                                    <img src="images/product-4.jpg" alt="product"/>
                                    <span>New</span>
                                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                                </a>
                                <!--text-->
                                <div class="new-product-text">
                                    <a href="#" class="new-product-title">Gold nelal theli</a>
                                    <span>Rs750.00</span>
                                </div>
                            </div><!--box-end-->
                    </div><!--slide-end-->

                    <!--Slide5-->
                         <div class="swiper-slide">
                        
                            <!--**box*****-->
                            <div class="new-product-box">
                                <!--img-->
                                <a href="#" class="new-product-img">
                                    <img src="images/product-5.jpg" alt="product"/>
                                    <span>New</span>
                                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                                </a>
                                <!--text-->
                                <div class="new-product-text">
                                    <a href="#" class="new-product-title">Hair-ornament for woman</a>
                                    <span>Rs500.00</span>
                                </div>
                            </div><!--box-end-->
                    </div><!--slide-end-->

                    <!--Slide6-->
                         <div class="swiper-slide">
                        
                            <!--**box*****-->
                            <div class="new-product-box">
                                <!--img-->
                                <a href="#" class="new-product-img">
                                    <img src="images/product-6.jpg" alt="product"/>
                                    <span>New</span>
                                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                                </a>
                                <!--text-->
                                <div class="new-product-text">
                                    <a href="#" class="new-product-title">Wedding necklace</a>
                                    <span>Rs900.00</span>
                                </div>
                            </div><!--box-end-->
                    </div><!--slide-end-->
                    
                     <!--Slide7-->
                         <div class="swiper-slide">
                        
                            <!--**box*****-->
                            <div class="new-product-box">
                                <!--img-->
                                <a href="#" class="new-product-img">
                                    <img src="images/product-7.jpg" alt="product"/>
                                    <span>New</span>
                                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                                </a>
                                <!--text-->
                                <div class="new-product-text">
                                    <a href="#" class="new-product-title">Pastal hair-ornament</a>
                                    <span>Rs600.00</span>
                                </div>
                            </div><!--box-end-->
                    </div><!--slide-end-->

                </div>
                <div class="swiper-pagination"></div>
            </div>


        </div>

    </section>


    <!--==Feature-Product============================-->
    <section id="new_product">
        <!--**heading*****-->
        <div class="new-product-heading">
            <h2>Featured products</h2>
            <p>Add our featured products to weekly lineup</p>
        </div>

        <div class="feature-product-container">

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-7.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">hair-ornament</a>
                    <span>Rs600.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-8.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Peacock Earing</a>
                    <span>Rs700.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-9.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Gold necklace</a>
                    <span>Rs900.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-10.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Pearl earing</a>
                    <span>Rs450.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-11.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Saree clip</a>
                    <span>Rs350.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-12.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Traditional earing</a>
                    <span>Rs750.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-13.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Rose-gold bangle</a>
                    <span>Rs700.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-14.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Black Bangle</a>
                    <span>Rs550.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-15.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Minimalistic studs</a>
                    <span>Rs500.00</span>
                </div>
            </div><!--box-end-->

            <!--**box*****-->
            <div class="new-product-box">
                <!--img-->
                <a href="#" class="new-product-img">
                    <img src="images/product-16.jpg" alt="product"/>
                    <span>New</span>
                    <button class="new-product-cart-btn"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</button>
                </a>
                <!--text-->
                <div class="new-product-text">
                    <a href="#" class="new-product-title">Silver earing</a>
                    <span>Rs700.00</span>
                </div>
            </div><!--box-end-->

        </div>
    </section>

    <!--==Testimonials===================================-->
    <section id="clients">
        <!--**heading*****-->
        <div class="client-heading">
            <h3>Testimonials</h3>
            <p>What they say</p>
        </div>

        <!--**container************-->
        <div class="client-box-container"><!-- Swiper -->
            <div class="swiper mySwiperTestimonials">
            <div class="swiper-wrapper">

                <!--Slide-->
                <div class="swiper-slide">
                    <!--box-->
                        <div class="client-box">
                <!--Profile-->
                <div class="client-profile">
                    <img src="images/t1.jpg" alt="client">
                    <div class="profile-text">
                        <strong>Aisha Patel</strong>
                        <span>Client</span>
                    </div>
                </div>
                <!--Rating-->
                <div class="rating">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <!--Comments-->
                <p>Absolutely stunning! The gold-plated ring looks so elegant and luxurious. Perfect for both casual and formal occasions. Highly recommend!</p>
                    </div><!--box-ends-->

                </div>

                <!--Slide-->
                <div class="swiper-slide">
                    <!--box-->
                        <div class="client-box">
            <!--Profile-->
            <div class="client-profile">
                <img src="images/t1.jpg" alt="client">
                <div class="profile-text">
                    <strong>James O'Connor</strong>
                    <span>Client</span>
                </div>
            </div>
            <!--Rating-->
            <div class="rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>
            <!--Comments-->
            <p>Great quality and stunning craftsmanship. The gold plating is flawless, and it feels so premium. Highly recommend!</p>
                    </div><!--box-ends-->
                    
            </div>

                <!--Slide-->
                <div class="swiper-slide">
                    <!--box-->
                        <div class="client-box">
            <!--Profile-->
            <div class="client-profile">
                <img src="images/t1.jpg" alt="client">
                <div class="profile-text">
                    <strong>Sophia Martinez</strong>
                    <span>Client</span>
                </div>
            </div>
            <!--Rating-->
            <div class="rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>
            <!--Comments-->
            <p>A perfect blend of style and affordability. The gold finish adds a touch of class, and it's versatile enough to wear daily or for special events</p>
                    </div><!--box-ends-->
                    
            </div>
            
            <!--Slide-->
            <div class="swiper-slide">
                <!--box-->
                    <div class="client-box">
        <!--Profile-->
        <div class="client-profile">
            <img src="images/t1.jpg" alt="client">
            <div class="profile-text">
                <strong>Rajesh Kumar</strong>
                <span>Client</span>
            </div>
        </div>
        <!--Rating-->
        <div class="rating">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
        </div>
        <!--Comments-->
        <p>Those earrings are exquisite! The gold-plated finish and detailed design make them look expensive. They’re comfortable to wear all day too!</p>
                </div><!--box-ends-->
                
        </div>

        <!--Slide-->
        <div class="swiper-slide">
            <!--box-->
                <div class="client-box">
        <!--Profile-->
        <div class="client-profile">
            <img src="images/t1.jpg" alt="client">
            <div class="profile-text">
                <strong>Emily Carter</strong>
                <span>Client</span>
            </div>
        </div>
        <!--Rating-->
        <div class="rating">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
        </div>
        <!--Comments-->
        <p>This hairpiece is gorgeous! The gold plating adds a touch of sophistication, and it stays securely in place. Perfect for weddings or parties.</p>
                </div><!--box-ends-->
                
        </div>
            </div>
            <div class="swiper-pagination"></div>
            </div>



        

        </div>

    </section>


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
                    <li><a href="products.php">Products</a></li>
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

    <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- Initialize Swiper -->
  <script>
    /*Product*/
    var swiper = new Swiper(".mySwiperNewProduct", {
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
        740: {
          slidesPerView: 3,
          spaceBetween: 20,
        },
        1000: {
          slidesPerView: 4,
          spaceBetween: 20,
        },
        1224: {
          slidesPerView: 5,
          spaceBetween: 20,
        },
      },
    });


    /*Testimonials  */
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
        740: {
          slidesPerView: 3,
          spaceBetween: 20,
        },
        1024: {/*this code apply before 1024px screen width*/
          slidesPerView: 5,/*Product per slide*/
          spaceBetween: 20,/*gap********/
        },
      },
    });

    /*fix header*/
    window.addEventListener('scroll',function(){
        var header = document.getElementById('header');
        if (window.scrollY >= 0){
            header.classList.add('header-fix');
        }
        else{
            header.classList.remove('header-fix');
        }
    })

  </script>

</body>
</html>
