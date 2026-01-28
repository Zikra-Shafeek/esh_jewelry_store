<?php 
session_start();
require_once 'admin/includes/config.php';

// Initialize variables
$error = '';
$success = isset($_SESSION['login_success']) ? $_SESSION['login_success'] : '';
unset($_SESSION['login_success']);

// Check if redirected from signup
if (isset($_SESSION['signup_success'])) {
    $success = $_SESSION['signup_success'];
    unset($_SESSION['signup_success']);
}

// Check if redirected from add-to-cart
$redirect_to_cart = isset($_GET['redirect_to_cart']) && $_GET['redirect_to_cart'] == 'true';
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        // Regular user login logic
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && isset($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            
            $_SESSION['login_success'] = "You have successfully logged in!";
            
            if ($redirect_to_cart && $product_id) {
                header("Location: add_to_cart.php?product_id=$product_id");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Please fill in all fields";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jewelry Store</title>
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
        /* Login Section */
        #login-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            background-color: #f8f8f8;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
        }
        .login-box h2 {
            font-size: 1.8rem;
            color: #202020;
            font-weight: 500;
            margin-bottom: 10px;
        }
        .login-box p {
            color: #707070;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            font-size: 0.9rem;
            color: #3b3b3b;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #3b3b3b;
            outline: none;
        }
        .input-group input:focus {
            border-color: var(--main-color);
        }
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: var(--main-color);
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .login-btn:hover {
            background-color: #b89a5e;
        }
        .login-footer {
            margin-top: 20px;
            text-align: center;
        }
        .login-footer p {
            font-size: 0.9rem;
            color: #707070;
        }
        .login-footer a {
            color: var(--main-color);
            text-decoration: none;
            font-size: 0.9rem;
        }
        .login-footer a:hover {
            text-decoration: underline;
        }
        :root {
            --main-color: #c7a97f;
        }
    </style>
</head>
<body>
    <?php if ($success): ?>
        <div class="notification success"><?= htmlspecialchars($success) ?></div>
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
                
            </div>
        </nav>
    </header>

    <!-- Login Section -->
    <section id="login-section">
        <div class="login-container">
            <div class="login-box">
                <h2>Login</h2>
                <p>Welcome back! Please login to your account.</p>
                <?php if ($error): ?>
                    <div class="notification error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="login.php" method="post">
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
                    <button type="submit" class="login-btn">Login</button>
                </form>
                <div class="login-footer">
                    <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
                    <a href="admin/login.php">Admin Login</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Company Box -->
            <div class="footer-company-box">
                <a href="index.php" class="logo">
                    <img src="images/logo.jpg" alt="logo"/>
                </a>
                <p>Timeless Elegance, Crafted for You.</p>
                <div class="footer-social">
                    <a href="https://web.facebook.com/excellent.silverhouse/" class="nav-user">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/excellent_silver_house/" class="nav-user">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>

            <!-- Link Box -->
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

        <!-- Bottom -->
        <div class="footer-bottom">
            <span class="footer-owner">Made by Excellent Silver House (ESH)</span>
            <span class="copyright">&copy; 2025 ESH. All rights reserved.</span>
        </div>
    </footer>

    <script>
        // Password toggle visibility
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });
        }
    </script>
</body>
</html>