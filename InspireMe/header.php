<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="index.php" class="logo">
                    <i class="fas fa-lightbulb"></i>
                    InspireMe
                </a>
            </div>
            
            <div class="nav-search">
                <form method="GET" action="search.php" class="search-form">
                    <input type="text" name="q" placeholder="Search innovations..." class="search-input">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                <a href="explore.php" class="nav-link"><i class="fas fa-compass"></i> Explore</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> Profile</a>
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="nav-link register-btn">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <div class="container">