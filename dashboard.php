<?php
require 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_profile'])) {
        $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
        $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $graduation_year = mysqli_real_escape_string($conn, $_POST['graduation_year']);
        $major = mysqli_real_escape_string($conn, $_POST['major']);
        $job_title = mysqli_real_escape_string($conn, $_POST['job_title']);
        $company = mysqli_real_escape_string($conn, $_POST['company']);

        if (strlen($username) > 20) {
            $msg = "Username cannot exceed 20 characters limits.";
        } else {
            $sql = "UPDATE users SET first_name='$first_name', last_name='$last_name', username='$username', graduation_year='$graduation_year', major='$major', job_title='$job_title', company='$company' WHERE id='$user_id'";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['username'] = $username;
                $msg = "Operational records modified successfully.";
            }
        }
    } elseif (isset($_POST['delete_account'])) {
        $sql = "DELETE FROM users WHERE id='$user_id'";
        if (mysqli_query($conn, $sql)) {
            session_destroy();
            header("Location: register.php");
            exit();
        }
    }
}

$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Dashboard</title>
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
            <li><a href="dashboard.php">👤 Profile</a></li>
            <li><a href="forum.php">💬 Forum</a></li>
            <li><a href="logout.php">Exit</a></li>
        </ul>
        <div class="nav-right">
            <span id="live-clock" class="clock-display"></span>
            <button id="theme-toggle" class="toggle-btn">🌓 Mode</button>
        </div>
    </div>
</nav>

<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-user">
            <div class="user-avatar">👤</div>
            <h4><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
            <p>Member Account</p>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="dashboard.php">⚙️ Personal Record</a></li>
            <li><a href="forum.php">💬 community</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="content-card">
            <h2>Modify Personal Index Card</h2>
            <?php if ($msg != ""): ?>
                <div class="success-msg"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>

            <form action="dashboard.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Username Handle</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" maxlength="20" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Graduation Year</label>
                        <input type="number" name="graduation_year" value="<?php echo htmlspecialchars($user['graduation_year']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Academic major</label>
                        <input type="text" name="major" value="<?php echo htmlspecialchars($user['major']); ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Current Employment Role</label>
                        <input type="text" name="job_title" value="<?php echo htmlspecialchars($user['job_title']); ?>">
                    </div>
                    <div class="form-group">
                        <label>company</label>
                        <input type="text" name="company" value="<?php echo htmlspecialchars($user['company']); ?>">
                    </div>
                </div>
                <button type="submit" name="update_profile" class="btn-primary">save changes</button>
            </form>

            <div class="danger-zone-box">
                <h3>delete account</h3>
                <p>this will permanetly delete your account and all your data</p>
                <form action="dashboard.php" method="POST" onsubmit="return confirm('Confirm profile structural purge?');">
                    <button type="submit" name="delete_account" class="btn-danger">delete my account</button>
                </form>
            </div>
        </div>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>