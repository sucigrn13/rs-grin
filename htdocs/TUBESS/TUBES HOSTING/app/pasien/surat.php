<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }

$user_id = intval($_SESSION['id']);
$pasienRes = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE user_id = $user_id");
$pasienRow = $pasienRes ? mysqli_fetch_assoc($pasienRes) : null;
$id_pasien = $pasienRow ? intval($pasienRow['id_pasien']) : 0;

$data = null;
if($id_pasien > 0){
    $data = mysqli_query($conn, "SELECT s.*, u.nama as nama_dokter FROM surat s
        JOIN dokter d ON s.dokter_id = d.id_dokter
        JOIN users u ON d.user_id = u.id
        WHERE s.pasien_id = $id_pasien
        ORDER BY s.id_surat DESC");
}

$labelJenis = ['rujukan' => 'Surat Rujukan', 'sakit' => 'Ket. Sakit', 'sehat' => 'Ket. Sehat'];
$classJenis = ['rujukan' => 'surat-type-rujukan', 'sakit' => 'surat-type-sakit', 'sehat' => 'surat-type-sehat'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Surat Saya – RS Grin Medika</title>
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
        <a href="surat.php" class="active"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Surat Saya</h1><p>Surat rujukan &amp; keterangan dari dokter</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Pasien</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header"><h3>📄 Daftar Surat Saya</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No. Surat</th><th>Jenis</th><th>Dokter</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $has=false; if($data){ while($r = mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td><span style="font-family:monospace;font-size:12px;"><?= htmlspecialchars($r['nomor_surat']); ?></span></td>
                    <td><span class="surat-type-badge <?= $classJenis[$r['jenis']] ?? '' ?>"><?= $labelJenis[$r['jenis']] ?? $r['jenis'] ?></span></td>
                    <td><strong>dr. <?= htmlspecialchars($r['nama_dokter']); ?></strong></td>
                    <td style="font-size:12.5px;color:#64748b;"><?= date('d M Y', strtotime($r['tanggal_surat'])); ?></td>
                    <td><a href="../surat/cetak.php?id=<?= $r['id_surat']; ?>" target="_blank" class="btn btn-sm btn-primary">🖨️ Lihat / Cetak</a></td>
                </tr>
                <?php endwhile; } if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada surat yang diterbitkan untuk Anda</div>
                </td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
