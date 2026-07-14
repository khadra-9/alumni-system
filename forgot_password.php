<?php
require 'database.php';
session_start();

$msg = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['request_reset'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            $token = rand(100000, 999999);
            mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE email='$email'");
            $msg = "Simulated Reset Channel: Code initialized. Active temporary verification OTP is: " . $token;
        } else {
            $error = "Supplied email address not located.";
        }
    } elseif (isset($_POST['reset_password'])) {
        $token = mysqli_real_escape_string($conn, $_POST['token']);
        $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
        
        $sql = "SELECT * FROM users WHERE reset_token = '$token' AND reset_token IS NOT NULL";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
            mysqli_query($conn, "UPDATE users SET password='$new_password', reset_token=NULL WHERE reset_token='$token'");
            $msg = "Password configuration updated. Proceed to login.";
        } else {
            $error = "Verification credentials expired or incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Password Recovery</title>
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
            <li><a href="login.php">🔑 Login</a></li>
        </ul>
        <div class="nav-right">
            <span id="live-clock" class="clock-display"></span>
            <button id="theme-toggle" class="toggle-btn">🌓 Mode</button>
        </div>
    </div>
</nav>

<div class="container" style="max-width: 600px; margin-top: 50px;">
    <h2>Account Token Recovery</h2>
    
    <?php if ($error != ""): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($msg != ""): ?>
        <div class="success-msg"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <div class="recovery-box">
        <form action="forgot_password.php" method="POST" class="recovery-section">
            <h3>Request Recovery Code</h3>
            <div class="form-group">
                <label>Registered Email Address</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" name="request_reset" class="btn-primary">Generate OTP</button>
        </form>

        <form action="forgot_password.php" method="POST" class="recovery-section">
            <h3>settings</h3>
            <div class="form-group">
                <label>OTP Token</label>
                <input type="text" name="token" required>
            </div>
            <div class="form-group">
                <label>Target Password</label>
                <input type="password" name="new_password" required>
            </div>
            <button type="submit" name="reset_password" class="btn-primary">Update Password</button>
        </form>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>