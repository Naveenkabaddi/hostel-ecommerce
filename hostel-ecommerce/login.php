<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/index.php');
    } else {
        redirect('index.php');
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h2><i class="fas fa-sign-in-alt"></i> Choose Login Type</h2>
        <p class="subtitle">Select whether you want to login as a user or an admin.</p>

        <div class="login-choice-grid">
            <a href="user-login.php" class="login-choice-card">
                <i class="fas fa-user"></i>
                <h3>User Login</h3>
                <p>Login to browse products, add to cart, and place orders.</p>
            </a>
            <a href="admin-login.php" class="login-choice-card">
                <i class="fas fa-user-shield"></i>
                <h3>Admin Login</h3>
                <p>Login to manage users, products, and orders.</p>
            </a>
        </div>

        <p class="auth-link">
            Don't have a user account? <a href="register.php">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
