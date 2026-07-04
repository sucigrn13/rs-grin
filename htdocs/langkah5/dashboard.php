<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Dashboard</h3>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="#">Content</a></li>
                <li><a href="#">About</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <span>Selamat Datang, <?php echo $_SESSION['user']; ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
            <div class="content">
                <h2>Selamat Datang</h2>
                <p>Anda berhasil login sebagai <strong><?php echo $_SESSION['user']; ?></strong>.</p>
                <div class="card">
                    <h4>Informasi Sesi</h4>
                    <p>Username: <?php echo $_SESSION['user']; ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
