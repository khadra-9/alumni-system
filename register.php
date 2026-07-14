<?php
require 'database.php';
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $graduation_year = mysqli_real_escape_string($conn, $_POST['graduation_year']);
    $major = mysqli_real_escape_string($conn, $_POST['major']);

    if ($first_name != "" && $last_name != "" && $username != "" && $email != "" && $password != "") {
        if (strlen($username) > 20) {
            $error = "Username cannot exceed 20 characters limits.";
        } else {
            $sql = "INSERT INTO users (first_name, last_name, username, email, password, graduation_year, major) VALUES ('$first_name', '$last_name', '$username', '$email', '$password', '$graduation_year', '$major')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Email address already registered.";
            }
        }
    } else {
        $error = "All mandatory fields must be completed.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Register</title>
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
            <li><a href="register.php">📝 Register</a></li>
        </ul>
        <div class="nav-right">
            <span id="live-clock" class="clock-display"></span>
            <button id="theme-toggle" class="toggle-btn">🌓 Mode</button>
        </div>
    </div>
</nav>

<div class="split-layout">
    <div class="split-side graphic-side">
        <div class="graphic-content">
            <h2>Join the Network</h2>
            <p>Create your standard alumni profile to start collaborating with peers globally.</p>
        </div>
    </div>
    <div class="split-side form-side">
        <div class="form-box">
            <h2>Registration</h2>
            <?php if ($error != ""): ?>
                <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form action="register.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" maxlength="20" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Graduation Year</label>
                        <input type="number" name="graduation_year" required>
                    </div>
                    <div class="form-group">
                        <label>Major Track</label>
                        <input type="text" name="major" required>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Register</button>
            </form>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>