<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$today = date('Y-m-d');
$filterTanggal = $_GET['tanggal'] ?? $today;
$filterTanggal = preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterTanggal) ? $filterTanggal : $today;

$data = mysqli_query($conn, "SELECT a.*, p.nama as nama_pasien, p.nik, u.nama as nama_dokter, d.spesialis
    FROM antrian a
    JOIN pasien p ON a.pasien_id = p.id_pasien
    JOIN dokter d ON a.dokter_id = d.id_dokter
    JOIN users u ON d.user_id = u.id
    WHERE a.tanggal = '$filterTanggal'
    ORDER BY u.nama ASC, a.nomor_antrian ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Monitor Antrian – RS Grin Medika</title>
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
        <a href="antrian.php" class="active"><span class="nav-icon">🎫</span> Monitor Antrian</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="dokter.php"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Monitor Antrian</h1><p>Pantau seluruh antrian pasien ke setiap dokter</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Administrator</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card" style="margin-bottom:20px;">
            <div class="card-body">
                <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Pilih Tanggal</label>
                        <input type="date" name="tanggal" value="<?= htmlspecialchars($filterTanggal); ?>" style="margin:0;">
                    </div>
                    <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
                    <a href="antrian.php" class="btn btn-outline">Hari Ini</a>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>🎫 Antrian Tanggal <?= date('d M Y', strtotime($filterTanggal)); ?></h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No. Antrian</th><th>Pasien</th><th>Dokter Tujuan</th><th>Keluhan</th><th>Status</th></tr></thead>
                <tbody>
                <?php $has=false; while($r = mysqli_fetch_assoc($data)): $has=true;
                    $badgeMap = ['menunggu'=>'badge-yellow','dipanggil'=>'badge-green','selesai'=>'badge-blue','batal'=>'badge-purple'];
                    $cls = $badgeMap[$r['status']] ?? 'badge-yellow';
                ?>
                <tr>
                    <td><strong style="font-family:monospace;">#<?= str_pad($r['nomor_antrian'],3,'0',STR_PAD_LEFT); ?></strong></td>
                    <td><strong><?= htmlspecialchars($r['nama_pasien']); ?></strong><br><span style="font-size:11px;color:#94a3b8;"><?= htmlspecialchars($r['nik']); ?></span></td>
                    <td>dr. <?= htmlspecialchars($r['nama_dokter']); ?><br><span style="font-size:11px;color:#94a3b8;"><?= htmlspecialchars($r['spesialis'] ?: 'Umum'); ?></span></td>
                    <td style="max-width:200px;"><?= htmlspecialchars($r['keluhan'] ?: '-'); ?></td>
                    <td><span class="badge <?= $cls; ?>"><?= ucfirst($r['status']); ?></span></td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:40px;margin-bottom:10px;">📭</div>Belum ada antrian pada tanggal ini</td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline" style="margin-top:16px;">← Kembali ke Dashboard</a>
    </div>
</div>
</body></html>
