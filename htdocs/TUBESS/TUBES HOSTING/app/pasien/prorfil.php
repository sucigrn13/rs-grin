<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }
$user_id = $_SESSION['id'];
$pasien = mysqli_query($conn,"SELECT p.*, u.username FROM pasien p JOIN users u ON p.user_id=u.id WHERE p.user_id='$user_id'");
$p = mysqli_fetch_assoc($pasien);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-wrap">
            <div class="logo-icon">🧑</div>
            <div><h2>RS Grin Medika</h2><div class="sub">Portal Pasien</div></div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu</div>
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Beranda</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Ambil Antrian</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php" class="active"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Profil Saya</h1><p>Informasi data diri Anda</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Pasien</div></div>
            </div>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <?php if($p): ?>
        <!-- Avatar Card -->
        <div style="background:linear-gradient(135deg,#047857,#10b981);border-radius:18px;padding:28px 28px;margin-bottom:20px;color:white;display:flex;align-items:center;gap:20px;box-shadow:0 8px 32px rgba(5,150,105,0.25);">
            <div style="width:72px;height:72px;background:rgba(255,255,255,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;flex-shrink:0;"><?= strtoupper(substr($p['nama'],0,1)); ?></div>
            <div>
                <div style="font-size:22px;font-weight:800;letter-spacing:-0.3px;"><?= htmlspecialchars($p['nama']); ?></div>
                <div style="font-size:13px;opacity:0.7;margin-top:3px;">NIK: <?= htmlspecialchars($p['nik']); ?></div>
                <span style="display:inline-flex;align-items:center;gap:5px;background:rgba(255,255,255,0.18);padding:4px 10px;border-radius:100px;font-size:12px;font-weight:600;margin-top:8px;">🧑 Pasien Terdaftar</span>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>📋 Data Diri</h3></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Nama Lengkap</span><span class="info-val"><?= htmlspecialchars($p['nama']); ?></span></div>
                <div class="info-row"><span class="info-label">NIK</span><span style="font-family:monospace;font-size:13px;font-weight:600;background:#f0fdf4;padding:3px 8px;border-radius:6px;color:#065f46;"><?= htmlspecialchars($p['nik']); ?></span></div>
                <div class="info-row"><span class="info-label">Jenis Kelamin</span><span class="info-val"><span class="badge <?= $p['jenis_kelamin']=='Laki-laki'?'badge-blue':'badge-green'; ?>"><?= htmlspecialchars($p['jenis_kelamin']); ?></span></span></div>
                <div class="info-row"><span class="info-label">Nomor HP</span><span class="info-val"><?= htmlspecialchars($p['no_hp']); ?></span></div>
                <?php if(isset($p['username'])): ?>
                <div class="info-row"><span class="info-label">Username</span><span class="info-val"><?= htmlspecialchars($p['username']); ?></span></div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-body" style="text-align:center;padding:48px;color:#94a3b8;">
                <div style="font-size:40px;margin-bottom:12px;">📭</div>
                <div style="font-weight:600;">Data profil belum tersedia</div>
                <div style="font-size:13px;margin-top:6px;">Hubungi administrator untuk melengkapi data Anda.</div>
            </div>
        </div>
        <?php endif; ?>
        <a href="dashboard.php" class="btn btn-outline">← Kembali ke Beranda</a>
    </div>
</div>
</body></html>
