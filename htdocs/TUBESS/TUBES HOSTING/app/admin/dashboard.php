<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$pasien = mysqli_query($conn,"SELECT COUNT(*) as total FROM pasien");
$jumlah_pasien = mysqli_fetch_assoc($pasien)['total'];
$dokter = mysqli_query($conn,"SELECT COUNT(*) as total FROM dokter");
$jumlah_dokter = mysqli_fetch_assoc($dokter)['total'];
$users = mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$jumlah_users = mysqli_fetch_assoc($users)['total'];
$periksa = mysqli_query($conn,"SELECT COUNT(*) as total FROM pemeriksaan");
$jumlah_periksa = $periksa ? mysqli_fetch_assoc($periksa)['total'] : 0;

$today = date('Y-m-d');
$antrianHariIni = mysqli_query($conn, "SELECT COUNT(*) as total FROM antrian WHERE tanggal = '$today'");
$jumlah_antrian_hari_ini = $antrianHariIni ? mysqli_fetch_assoc($antrianHariIni)['total'] : 0;
$antrianMenunggu = mysqli_query($conn, "SELECT COUNT(*) as total FROM antrian WHERE tanggal = '$today' AND status = 'menunggu'");
$jumlah_antrian_menunggu = $antrianMenunggu ? mysqli_fetch_assoc($antrianMenunggu)['total'] : 0;

$pendingPasien = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='pasien' AND id NOT IN (SELECT user_id FROM pasien WHERE user_id IS NOT NULL)");
$jumlah_pending_pasien = mysqli_fetch_assoc($pendingPasien)['total'];
$pendingDokter = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='dokter' AND id NOT IN (SELECT user_id FROM dokter)");
$jumlah_pending_dokter = mysqli_fetch_assoc($pendingDokter)['total'];
$totalPending = $jumlah_pending_pasien + $jumlah_pending_dokter;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-wrap">
            <div class="logo-icon">🏥</div>
            <div>
                <h2>RS Grin Medika</h2>
                <div class="sub">Panel Administrator</div>
            </div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu Utama</div>
        <a href="dashboard.php" class="active"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Monitor Antrian</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien <?php if($jumlah_pending_pasien > 0): ?><span class="nav-badge"><?= $jumlah_pending_pasien; ?></span><?php endif; ?></a>
        <a href="dokter.php"><span class="nav-icon">👨‍⚕️</span> Data Dokter <?php if($jumlah_pending_dokter > 0): ?><span class="nav-badge"><?= $jumlah_pending_dokter; ?></span><?php endif; ?></a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../auth/logout.php">🚪 Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
            <h1>Dashboard</h1>
            <p>Ringkasan data rumah sakit — <?= date('l, d F Y'); ?></p>
        </div>
        <div class="topbar-right">
            <div class="topbar-badge">🟢 Sistem Online</div>
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div>
                    <div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div>
                    <div style="font-size:11px;color:#64748b;">Administrator</div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">

        <?php if(!empty($_SESSION['previous_login'])): ?>
        <script>alert("🍪 Login terakhir Anda: " + <?= json_encode($_SESSION['previous_login']) ?> + " (tersimpan lewat cookie)");</script>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="banner-content">
                <div class="eyebrow">Selamat Datang Kembali</div>
                <h2>Halo, <?= $_SESSION['nama']; ?>! 👋</h2>
                <p>Pantau dan kelola seluruh operasional RS Grin Medika dari sini.</p>
            </div>
            <div class="banner-emoji">🏥</div>
        </div>

        <?php if($totalPending > 0): ?>
        <div class="alert" style="background:#fffbeb;color:#92400e;border-left:4px solid #f59e0b;margin-bottom:24px;">
            🆕 Ada <strong>&nbsp;<?= $totalPending; ?> pendaftaran baru&nbsp;</strong> yang menunggu dilengkapi datanya
            (<?= $jumlah_pending_pasien; ?> pasien, <?= $jumlah_pending_dokter; ?> dokter).
            <a href="pasien.php" style="margin-left:auto;color:#92400e;font-weight:700;text-decoration:underline;">Lihat &amp; lengkapi →</a>
        </div>
        <?php endif; ?>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">🧑‍⚕️</div>
                <div class="stat-info">
                    <h3><?= $jumlah_pasien; ?></h3>
                    <p>Total Pasien</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">👨‍⚕️</div>
                <div class="stat-info">
                    <h3><?= $jumlah_dokter; ?></h3>
                    <p>Total Dokter</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow">👥</div>
                <div class="stat-info">
                    <h3><?= $jumlah_users; ?></h3>
                    <p>Total Pengguna</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">📋</div>
                <div class="stat-info">
                    <h3><?= $jumlah_periksa; ?></h3>
                    <p>Pemeriksaan</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow">🎫</div>
                <div class="stat-info">
                    <h3><?= $jumlah_antrian_hari_ini; ?></h3>
                    <p>Antrian Hari Ini (<?= $jumlah_antrian_menunggu; ?> menunggu)</p>
                </div>
            </div>
        </div>

        <!-- RS Profile Card (Info RS Menarik) -->
        <div class="rs-profile-card">
            <div class="rs-profile-header">
                <h3>🏥 RS Grin Medika</h3>
                <p>Rumah Sakit Tipe B · Terakreditasi KARS Paripurna · Beroperasi sejak 2005</p>
            </div>
            <div class="rs-profile-stats">
                <div class="rs-profile-stat">
                    <div class="n">50<span>+</span></div>
                    <div class="l">Dokter Spesialis</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">200<span>+</span></div>
                    <div class="l">Tempat Tidur</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">24<span>h</span></div>
                    <div class="l">Layanan IGD</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">15<span>+</span></div>
                    <div class="l">Poli Klinik</div>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header"><h3>⚡ Aksi Cepat</h3></div>
                <div class="card-body">
                    <div class="quick-actions" style="grid-template-columns:1fr 1fr;">
                        <a href="tambah_pasien.php" class="quick-action">
                            <div class="qa-icon">➕</div><p>Tambah Pasien</p>
                        </a>
                        <a href="tambah_dokter.php" class="quick-action">
                            <div class="qa-icon">👨‍⚕️</div><p>Tambah Dokter</p>
                        </a>
                        <a href="pasien.php" class="quick-action">
                            <div class="qa-icon">📋</div><p>Daftar Pasien</p>
                        </a>
                        <a href="dokter.php" class="quick-action">
                            <div class="qa-icon">🩺</div><p>Daftar Dokter</p>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Sistem -->
            <div class="card">
                <div class="card-header"><h3>ℹ️ Info Sistem</h3></div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">📅 Tanggal</span>
                        <span class="info-val"><?= date('d M Y'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">⏰ Jam</span>
                        <span class="info-val"><?= date('H:i'); ?> WIB</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🌐 Status Sistem</span>
                        <span class="badge badge-green">🟢 Online</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🔖 Versi</span>
                        <span class="info-val">v2.0.0</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">👤 Login sebagai</span>
                        <span class="badge badge-purple">Admin</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</body>
</html>
