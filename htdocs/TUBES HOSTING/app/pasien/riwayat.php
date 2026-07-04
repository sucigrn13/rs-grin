<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }
$user_id = $_SESSION['id'];
$pasien = mysqli_query($conn,"SELECT * FROM pasien WHERE user_id='$user_id'");
$p = mysqli_fetch_assoc($pasien);
$id_pasien = $p['id_pasien'] ?? 0;
$data = mysqli_query($conn,"SELECT * FROM pemeriksaan WHERE pasien_id='$id_pasien' ORDER BY id_periksa DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pemeriksaan – RS Grin Medika</title>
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
        <a href="riwayat.php" class="active"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Riwayat Pemeriksaan</h1><p>Rekam medis dan riwayat kesehatan Anda</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Pasien</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header"><h3>📋 Riwayat Pemeriksaan Saya</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>Tanggal</th><th>Keluhan</th><th>Diagnosa</th><th>Tindakan</th><th>Resep Obat</th></tr></thead>
                <tbody>
                <?php $has=false; while($r=mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td><span style="font-size:12px;font-weight:600;color:#64748b;"><?= date('d M Y', strtotime($r['tanggal'])); ?></span></td>
                    <td><?= htmlspecialchars($r['keluhan']); ?></td>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($r['diagnosa']); ?></span></td>
                    <td><?= htmlspecialchars($r['tindakan']); ?></td>
                    <td><?= htmlspecialchars($r['resep']); ?></td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada riwayat pemeriksaan</div>
                    <div style="font-size:13px;margin-top:6px;">Hubungi dokter untuk melakukan pemeriksaan pertama Anda.</div>
                </td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline">← Kembali ke Beranda</a>
    </div>
</div>
</body></html>
