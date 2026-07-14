<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="banner-container">
        <img src="banner.jpg" alt="Banner" class="banner-img">
    </div>
</header>

<nav class="navbar">
    <div class="nav-container">
        <img src="logo.jpg" alt="Logo" class="logo">
        <ul class="nav-links">
            <li><a href="index.php">🏠 Home</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
                <?php else: ?>
                    <li><a href="dashboard.php">👤 Dashboard</a></li>
                <?php endif; ?>
                <li><a href="forum.php">💬 Forum</a></li>
                <li><a href="logout.php">Exit</a></li>
            <?php else: ?>
                <li><a href="login.php">🔑 Login</a></li>
                <li><a href="register.php">📝 Register</a></li>
            <?php endif; ?>
        </ul>
        <div class="nav-right">
            <span id="live-clock" class="clock-display"></span>
            <button id="theme-toggle" class="toggle-btn">🌓 Mode</button>
        </div>
    </div>
</nav>

<div class="landing-hero">
    <div class="hero-content">
        <h1>Welcome Golis University students</h1>
        <p>this is a place to stay connected with your old friends and classmate graduates.</p>
        <a href="register.php" class="hero-btn">Start Journey</a>
    </div>
</div>

<div class="container">
    <div class="features-grid">
        <div class="feature-card">
            <h3>Our graduates</h3>
            <p>Look up your University friends and see where they are working now.</p>
        </div>
        <div class="feature-card">
            <h3>Discussion board</h3>
            <p>Post questions,share study tips,and chat with other student easily.</p>
        </div>
        <div class="feature-card">
            <h3>Career Development</h3>
            <p>Track general market conditions, employment rates, and structural industry insights.</p>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>