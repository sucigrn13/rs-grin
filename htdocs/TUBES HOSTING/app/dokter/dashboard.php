<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

// Count pasien for this doctor
$total_pasien = mysqli_query($conn,"SELECT COUNT(*) as total FROM pasien");
$jml_pasien = mysqli_fetch_assoc($total_pasien)['total'];
$total_periksa = mysqli_query($conn,"SELECT COUNT(*) as total FROM pemeriksaan");
$jml_periksa = $total_periksa ? mysqli_fetch_assoc($total_periksa)['total'] : 0;

// Antrian hari ini untuk dokter yang sedang login
$jml_menunggu = 0;
$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = " . intval($_SESSION['id']));
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;
if($dokterRow){
    $id_dokter = intval($dokterRow['id_dokter']);
    $today = date('Y-m-d');
    $antrianRes = mysqli_query($conn, "SELECT COUNT(*) as total FROM antrian WHERE dokter_id = $id_dokter AND tanggal = '$today' AND status = 'menunggu'");
    $jml_menunggu = $antrianRes ? intval(mysqli_fetch_assoc($antrianRes)['total']) : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Dokter – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-wrap">
            <div class="logo-icon">🩺</div>
            <div><h2>RS Grin Medika</h2><div class="sub">Portal Dokter</div></div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu</div>
        <a href="dashboard.php" class="active"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Antrian Hari Ini <?php if($jml_menunggu > 0): ?><span class="nav-badge"><?= $jml_menunggu; ?></span><?php endif; ?></a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Dashboard Dokter</h1><p>Selamat bekerja — <?= date('l, d F Y'); ?></p></div>
        <div class="topbar-right">
            <div class="topbar-badge">🟢 Jadwal Aktif</div>
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div>
                    <div style="font-weight:700;font-size:13px;">dr. <?= $_SESSION['nama']; ?></div>
                    <div style="font-size:11px;color:#64748b;">Dokter</div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">

        <?php if(!empty($_SESSION['previous_login'])): ?>
        <script>alert("🍪 Login terakhir Anda: " + <?= json_encode($_SESSION['previous_login']) ?> + " (tersimpan lewat cookie)");</script>
        <?php endif; ?>

        <div class="welcome-banner">
            <div class="banner-content">
                <div class="eyebrow">Portal Dokter</div>
                <h2>Selamat Datang, dr. <?= $_SESSION['nama']; ?>! 👋</h2>
                <p>Semoga hari Anda penuh berkah. Pasien siap menunggu pelayanan Anda.</p>
            </div>
            <div class="banner-emoji">🩺</div>
        </div>

        <!-- Stats Dokter -->
        <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
            <div class="stat-card">
                <div class="stat-icon yellow">🎫</div>
                <div class="stat-info"><h3><?= $jml_menunggu; ?></h3><p>Antrian Menunggu Hari Ini</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">🧑‍⚕️</div>
                <div class="stat-info"><h3><?= $jml_pasien; ?></h3><p>Total Pasien RS</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">📋</div>
                <div class="stat-info"><h3><?= $jml_periksa; ?></h3><p>Total Pemeriksaan</p></div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="antrian.php" class="quick-action">
                <div class="qa-icon">🎫</div><p>Antrian Hari Ini</p>
            </a>
            <a href="pasien.php" class="quick-action">
                <div class="qa-icon">🧑‍⚕️</div><p>Data Pasien</p>
            </a>
            <a href="riwayat.php" class="quick-action">
                <div class="qa-icon">📋</div><p>Riwayat Pemeriksaan</p>
            </a>
        </div>

        <div class="card">
            <div class="card-header"><h3>📌 Alur Pemeriksaan</h3></div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div style="display:flex;align-items:flex-start;gap:16px;padding:16px;background:#f8fafc;border-radius:14px;border-left:4px solid var(--primary);">
                        <div style="width:40px;height:40px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:16px;flex-shrink:0;">1</div>
                        <div><strong style="font-size:14px;">Pilih Pasien</strong><p style="font-size:13px;color:#64748b;margin-top:3px;">Buka menu "Data Pasien" untuk melihat daftar pasien yang perlu diperiksa.</p></div>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:16px;padding:16px;background:#f8fafc;border-radius:14px;border-left:4px solid var(--teal);">
                        <div style="width:40px;height:40px;background:var(--teal);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:16px;flex-shrink:0;">2</div>
                        <div><strong style="font-size:14px;">Isi Form Pemeriksaan</strong><p style="font-size:13px;color:#64748b;margin-top:3px;">Catat keluhan, diagnosa, tindakan, dan resep obat pada form pemeriksaan.</p></div>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:16px;padding:16px;background:#f8fafc;border-radius:14px;border-left:4px solid #8b5cf6;">
                        <div style="width:40px;height:40px;background:#8b5cf6;border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:16px;flex-shrink:0;">3</div>
                        <div><strong style="font-size:14px;">Lihat Riwayat</strong><p style="font-size:13px;color:#64748b;margin-top:3px;">Pantau seluruh riwayat pemeriksaan yang telah dilakukan.</p></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</body></html>
