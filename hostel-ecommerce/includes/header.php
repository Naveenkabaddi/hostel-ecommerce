<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>HostelMarket</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo $base_url; ?>index.php" class="nav-logo">
            <i class="fas fa-store"></i> HostelMarket
        </a>

        <div class="nav-search">
            <form action="<?php echo $base_url; ?>index.php" method="GET">
                <input type="text" name="search" placeholder="Search products..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="nav-links">
            <a href="<?php echo $base_url; ?>index.php"><i class="fas fa-home"></i> Home</a>
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo $base_url; ?>cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="<?php echo $base_url; ?>wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
                <a href="<?php echo $base_url; ?>add-product.php"><i class="fas fa-plus-circle"></i> Sell</a>
                <div class="dropdown">
                    <a href="#" class="dropbtn"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?> <i class="fas fa-caret-down"></i></a>
                    <div class="dropdown-content">
                        <a href="<?php echo $base_url; ?>profile.php"><i class="fas fa-id-card"></i> My Profile</a>
                        <a href="<?php echo $base_url; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php if (isAdmin()): ?>
                            <a href="<?php echo $base_url; ?>admin/index.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="<?php echo $base_url; ?>register.php" class="btn-register"><i class="fas fa-user-plus"></i> Sign Up</a>
            <?php endif; ?>
            <button class="theme-toggle" id="themeToggle"><i class="fas fa-moon"></i></button>
        </div>

        <button class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
    <a href="<?php echo $base_url; ?>index.php"><i class="fas fa-home"></i> Home</a>
    <?php if (isLoggedIn()): ?>
        <a href="<?php echo $base_url; ?>cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
        <a href="<?php echo $base_url; ?>wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
        <a href="<?php echo $base_url; ?>add-product.php"><i class="fas fa-plus-circle"></i> Sell</a>
        <a href="<?php echo $base_url; ?>profile.php"><i class="fas fa-user"></i> Profile</a>
        <a href="<?php echo $base_url; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php if (isAdmin()): ?>
            <a href="<?php echo $base_url; ?>admin/index.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
        <?php endif; ?>
    <?php else: ?>
        <a href="<?php echo $base_url; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="<?php echo $base_url; ?>register.php"><i class="fas fa-user-plus"></i> Sign Up</a>
    <?php endif; ?>
</div>

<main class="main-content">
