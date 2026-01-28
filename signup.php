<?php
session_start();
require_once 'admin/includes/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate inputs
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = "Email already exists";
        } else {
            // Hash password and create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (email, password, created_at) VALUES (?, ?, NOW())");
            
            if ($stmt->execute([$email, $hashed_password])) {
                $_SESSION['signup_success'] = "Account created successfully! Please login.";
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Jewelry Store</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="shortcut icon" href="images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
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
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #777;
        }
    </style>
</head>
<body>
    <?php if ($error): ?>
        <div class="notification error"><?= $error ?></div>
        <script>
            setTimeout(() => {
                document.querySelector('.notification').remove();
            }, 3000);
        </script>
    <?php endif; ?>
    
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
                    <span>0</span>
                </a>
            </div>
        </nav>
    </header>

    <!-- Signup Section -->
    <section id="login-section">
        <div class="login-container">
            <div class="login-box">
                <div id="signup-form">
                    <h2>Sign Up</h2>
                    <p>Create a new account to get started.</p>
                    <form action="signup.php" method="post">
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="input-group">
                            <label for="password">Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                                <i class="fa-solid fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="confirm_password">Confirm Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                                <i class="fa-solid fa-eye password-toggle" id="toggleConfirmPassword"></i>
                            </div>
                        </div>
                        <button type="submit" class="login-btn">Sign Up</button>
                    </form>
                    <div class="login-footer">
                        <p>Already have an account? <a href="login.php">Login</a></p>
                    </div>
                </div>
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

    <script>
        // Password toggle visibility
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#confirm_password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
        
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>