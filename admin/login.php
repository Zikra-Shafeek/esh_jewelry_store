<?php
require_once __DIR__ . '/includes/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$login_attempts = $_SESSION['login_attempts'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if not blocked
    if ($login_attempts >= LOGIN_ATTEMPTS_LIMIT) {
        $error = "Too many failed attempts. Please try again in 30 minutes.";
    } else {
        // Sanitize inputs
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        
        try {
            // Get admin from database
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Successful login
                session_regenerate_id(true);
                
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['LAST_ACTIVITY'] = time();
                
                // Reset login attempts
                unset($_SESSION['login_attempts']);
                
                // Update last login
                $pdo->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?")
                   ->execute([$admin['id']]);
                
                header("Location: dashboard.php");
                exit;
            } else {
                // Failed attempt
                $_SESSION['login_attempts'] = $login_attempts + 1;
                $error = "Invalid email or password";
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            $error = "System error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Jewelry Store</title>
    <link rel="shortcut icon" href="../images/logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            margin: 0px;
            padding: 0px;
            box-sizing: border-box;
            font-family: poppins;
        }
        
        :root {
            --main-color: #c7a97f;
            --main-light-color: #fffbf0;
            --secondary-color: #551756;
        }
        
        body {
            background-color: #f8f8f8;
        }
        
        /* Notification Styles */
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
        
        /* Login Section */
        #login-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
            background-color: #f8f8f8;
            min-height: 100vh;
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
            text-align: center;
        }
        
        .login-box p {
            color: #707070;
            font-size: 0.9rem;
            margin-bottom: 20px;
            text-align: center;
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
            display: flex;
            align-items: center;
            justify-content: center;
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
        
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 8px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        #buttonText {
            display: inline;
        }
        
        #buttonLoading {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Login Section -->
    <section id="login-section">
        <div class="login-container">
            <div class="login-box">
                <h2>Admin Login</h2>
                <p>Access the admin dashboard with your credentials</p>
                
                <?php if ($error): ?>
                    <div class="notification error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <?php if ($login_attempts < LOGIN_ATTEMPTS_LIMIT): ?>
                    <form method="POST" id="loginForm">
                        <div class="input-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="Enter your admin email" required>
                        </div>
                        <div class="input-group">
                            <label for="password">Password</label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                                <i class="fa-solid fa-eye password-toggle" id="togglePassword"></i>
                            </div>
                        </div>
                        <button type="submit" class="login-btn" id="loginButton">
                            <span id="buttonText">Login</span>
                            <span id="buttonLoading">
                                <span class="loading-spinner"></span> Authenticating...
                            </span>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="notification error">
                        <i class="fas fa-lock"></i> Account temporarily locked due to multiple failed attempts. Please try again later.
                    </div>
                <?php endif; ?>
                
                <div class="login-footer">
                    <a href="../index.php">&larr; Back to Store</a>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Password toggle
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });
        }

        // Form submission loading state
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const buttonText = document.getElementById('buttonText');
        const buttonLoading = document.getElementById('buttonLoading');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                buttonText.style.display = 'none';
                buttonLoading.style.display = 'inline';
                loginButton.disabled = true;
            });
        }
        
        // Remove notification after 3 seconds
        setTimeout(() => {
            const notification = document.querySelector('.notification');
            if (notification) {
                notification.remove();
            }
        }, 3000);
    </script>
</body>
</html>