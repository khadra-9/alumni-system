<?php
require 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$search = "";
if (isset($_POST['search'])) {
    $search = mysqli_real_escape_string($conn, $_POST['search']);
}

$sql = "SELECT first_name, last_name, username, graduation_year, major, job_title, company FROM users WHERE role = 'user' AND (username LIKE '%$search%' OR major LIKE '%$search%' OR first_name LIKE '%$search%')";
$result = mysqli_query($conn, $sql);

$total_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
$total_res = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_res);
$total_alumni = $total_row['total'];

$employed_sql = "SELECT COUNT(*) as employed FROM users WHERE role = 'user' AND job_title IS NOT NULL AND job_title != ''";
$employed_res = mysqli_query($conn, $employed_sql);
$employed_row = mysqli_fetch_assoc($employed_res);
$employed_alumni = $employed_row['employed'];

$employment_rate = $total_alumni > 0 ? round(($employed_alumni / $total_alumni) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alumni System - Administrator</title>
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
            <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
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
            <div class="user-avatar">💻</div>
            <h4>System Admin</h4>
            <p>Control Authority</p>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="admin_dashboard.php">📊 Central Metrics</a></li>
            <li><a href="forum.php">💬 Monitor Board</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="metrics-row">
            <div class="metric-card">
                <div class="metric-info">
                    <h3>Total Profiles</h3>
                    <p><?php echo $total_alumni; ?></p>
                </div>
                <div class="metric-icon">👥</div>
            </div>
            <div class="metric-card">
                <div class="metric-info">
                    <h3>Employed Records</h3>
                    <p><?php echo $employed_alumni; ?></p>
                </div>
                <div class="metric-icon">💼</div>
            </div>
            <div class="metric-card specialized">
                <div class="metric-info">
                    <h3>Net Employment</h3>
                    <p><?php echo $employment_rate; ?>%</p>
                </div>
                <div class="metric-icon">📈</div>
            </div>
        </div>

        <div class="content-card">
            <div class="card-header-actions">
                <h2>Alumni Distribution Report</h2>
                <form action="admin_dashboard.php" method="POST" class="search-form">
                    <input type="text" name="search" placeholder="Filter index records..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn-search">Query</button>
                </form>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Alumni Name</th>
                            <th>System Identity</th>
                            <th>Graduation</th>
                            <th>Academic Major</th>
                            <th>Operational Role</th>
                            <th>company name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['graduation_year']); ?></td>
                                <td><?php echo htmlspecialchars($row['major']); ?></td>
                                <td><?php echo (!empty($row['job_title'])) ? htmlspecialchars($row['job_title']) : 'Unreported'; ?></td>
                                <td><?php echo (!empty($row['company'])) ? htmlspecialchars($row['company']) : 'None'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>