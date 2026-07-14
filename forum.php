<?php
require 'database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_post'])) {
    $post_text = mysqli_real_escape_string($conn, $_POST['post_text']);
    if ($post_text != "") {
        mysqli_query($conn, "INSERT INTO forum_posts (user_id, username, post_text) VALUES ('$user_id', '$username', '$post_text')");
    }
}

$result = mysqli_query($conn, "SELECT * FROM forum_posts ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Public Forum</title>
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
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
            <?php else: ?>
                <li><a href="dashboard.php">👤 Dashboard</a></li>
            <?php endif; ?>
            <li><a href="forum.php">💬 Forum</a></li>
            <li><a href="logout.php">Exit</a></li>
        </ul>
        <div class="nav-right">
            <span id="live-clock" class="clock-display"></span>
            <button id="theme-toggle" class="toggle-btn">🌓 Mode</button>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 30px;">
    <div class="forum-interface">
        <h2>Corporate Communication & Forum Square</h2>
        
        <div class="post-creation-box">
            <form action="forum.php" method="POST">
                <textarea name="post_text" placeholder="Broadcast systemic messages, job opportunities, or developmental remarks..." required></textarea>
                <button type="submit" name="submit_post" class="btn-primary" style="width: auto; padding: 10px 30px;">Publish Announcement</button>
            </form>
        </div>

        <div class="forum-stream">
            <h3>Recent Matrix Transmissions</h3>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="stream-card">
                    <div class="card-meta">
                        <span class="user-tag">@<?php echo htmlspecialchars($row['username']); ?></span>
                        <span class="time-tag"><?php echo htmlspecialchars($row['created_at']); ?></span>
                    </div>
                    <p class="card-message"><?php echo htmlspecialchars($row['post_text']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>