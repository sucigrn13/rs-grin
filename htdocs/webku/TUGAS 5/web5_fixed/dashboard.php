<?php
ini_set('session.save_path', __DIR__ . '/sessions');
if (!is_dir(__DIR__ . '/sessions')) mkdir(__DIR__ . '/sessions', 0777, true);
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kuliner Sulawesi Selatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TOPBAR fixed full width -->
<div class="topbar">
    <span class="topbar-title">Kuliner Sulawesi Selatan</span>
    <span class="topbar-greeting">Hi, <?= htmlspecialchars($username) ?> 👋</span>
</div>

<!-- SIDEBAR fixed kiri -->
<div class="sidebar">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="makanan_khas.php">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</div>

<!-- KONTEN (margin-left = lebar sidebar) -->
<div class="page-wrap">
    <div class="welcome-card">
        <div class="icon">🍲</div>
        <h2>Selamat Datang, <?= htmlspecialchars($username) ?>!</h2>
        <p>Anda telah berhasil login ke <strong>Portal Kuliner &amp; Wisata Sulawesi Selatan</strong>.<br>
        Gunakan menu di sebelah kiri untuk mengelola data makanan khas daerah.</p>
    </div>
</div>

<!-- FOOTER: position fixed bottom left 0 width 100% — benar-benar full -->
<div class="page-footer">
    &copy; 2026 Kuliner Sulawesi Selatan
</div>

</body>
</html>
