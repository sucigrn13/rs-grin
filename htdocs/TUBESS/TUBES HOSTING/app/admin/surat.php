<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$data = mysqli_query($conn, "SELECT s.*, p.nama as nama_pasien, p.nik, u.nama as nama_dokter FROM surat s
    JOIN pasien p ON s.pasien_id = p.id_pasien
    JOIN dokter d ON s.dokter_id = d.id_dokter
    JOIN users u ON d.user_id = u.id
    ORDER BY s.id_surat DESC");

$labelJenis = ['rujukan' => 'Surat Rujukan', 'sakit' => 'Ket. Sakit', 'sehat' => 'Ket. Sehat'];
$classJenis = ['rujukan' => 'surat-type-rujukan', 'sakit' => 'surat-type-sakit', 'sehat' => 'surat-type-sehat'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Surat Pasien – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-wrap">
            <div class="logo-icon">🏥</div>
            <div><h2>RS Grin Medika</h2><div class="sub">Panel Administrator</div></div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu Utama</div>
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Monitor Antrian</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="dokter.php"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php" class="active"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Surat Pasien</h1><p>Pantau seluruh surat rujukan &amp; keterangan yang diterbitkan dokter</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Administrator</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header"><h3>📄 Seluruh Surat Diterbitkan</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No. Surat</th><th>Jenis</th><th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $has=false; while($r = mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td><span style="font-family:monospace;font-size:12px;"><?= htmlspecialchars($r['nomor_surat']); ?></span></td>
                    <td><span class="surat-type-badge <?= $classJenis[$r['jenis']] ?? '' ?>"><?= $labelJenis[$r['jenis']] ?? $r['jenis'] ?></span></td>
                    <td><strong><?= htmlspecialchars($r['nama_pasien']); ?></strong><br><span style="font-size:11px;color:#94a3b8;"><?= htmlspecialchars($r['nik']); ?></span></td>
                    <td>dr. <?= htmlspecialchars($r['nama_dokter']); ?></td>
                    <td style="font-size:12.5px;color:#64748b;"><?= date('d M Y', strtotime($r['tanggal_surat'])); ?></td>
                    <td><a href="../surat/cetak.php?id=<?= $r['id_surat']; ?>" target="_blank" class="btn btn-sm btn-outline">🖨️ Lihat</a></td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="6" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada surat yang diterbitkan</div>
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
