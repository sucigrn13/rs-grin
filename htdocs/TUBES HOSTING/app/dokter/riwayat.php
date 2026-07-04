<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }
$data = mysqli_query($conn,"SELECT pm.*, ps.nama as nama_pasien, ps.nik FROM pemeriksaan pm JOIN pasien ps ON pm.pasien_id=ps.id_pasien ORDER BY pm.id_periksa DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Periksa – RS Grin Medika</title>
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
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Antrian Hari Ini</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="riwayat.php" class="active"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Riwayat Pemeriksaan</h1><p>Seluruh riwayat pemeriksaan pasien</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;">dr. <?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Dokter</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header"><h3>📋 Riwayat Pemeriksaan</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>Tanggal</th><th>Pasien</th><th>Keluhan</th><th>Diagnosa</th><th>Resep Obat</th></tr></thead>
                <tbody>
                <?php $has=false; while($r=mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td><span style="font-size:12px;font-weight:600;color:#64748b;"><?= date('d M Y', strtotime($r['tanggal'])); ?></span></td>
                    <td><strong><?= htmlspecialchars($r['nama_pasien']); ?></strong><br><span style="font-size:11px;color:#94a3b8;"><?= htmlspecialchars($r['nik']); ?></span></td>
                    <td style="max-width:180px;"><?= htmlspecialchars($r['keluhan']); ?></td>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($r['diagnosa']); ?></span></td>
                    <td style="max-width:180px;"><?= htmlspecialchars($r['resep']); ?></td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:40px;margin-bottom:10px;">📭</div>Belum ada riwayat pemeriksaan</td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
