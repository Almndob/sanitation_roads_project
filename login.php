<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// If already logged in, redirect to home
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect(SITE_URL . '/admin/dashboard.php');
    } else {
        redirect(SITE_URL . '/pages/dashboard.php');
    }
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $result = loginUser($email, $password);
    if ($result['success']) {
        // Redirect based on role
        if ($result['role'] === 'admin') {
            redirect(SITE_URL . '/admin/dashboard.php');
        } else {
            redirect(SITE_URL . '/pages/dashboard.php');
        }
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="navbar">
            <a href="index.php" class="logo">
                <span>🛣️</span> <?php echo SITE_NAME; ?>
            </a>
            <nav class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="register.php">Register</a></li>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div style="max-width: 500px; margin: 3rem auto;">
                <div class="card">
                    <div class="card-header">
                        <h1 class="card-title">Login to Your Account</h1>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-error"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST" data-validate="true">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>

                            <div class="form-group">
                                <label for="password">Password *</label>
                                <input type="password" id="password" name="password" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </form>

                        <p style="text-align: center; margin-top: 1.5rem;">
                            Don't have an account? <a href="register.php">Register here</a>
                        </p>

                        <hr style="margin: 1.5rem 0;">

                        <div style="text-align: center; background: var(--light-color); padding: 1rem; border-radius: 4px;">
                            <p><strong>Demo Credentials:</strong></p>
                            <p>
                                <strong>Admin:</strong><br>
                                Email: admin@example.com<br>
                                Password: 123456
                            </p>
                            <p>
                                <strong>Citizen:</strong><br>
                                Email: ahmed@example.com<br>
                                Password: 123456
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
