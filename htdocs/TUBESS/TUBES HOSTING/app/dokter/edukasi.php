<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

$kategoriAktif = trim($_GET['kategori'] ?? '');
$kategoriListRes = mysqli_query($conn, "SELECT DISTINCT kategori FROM video_edukasi ORDER BY kategori ASC");
$kategoriList = [];
while($k = mysqli_fetch_assoc($kategoriListRes)){ $kategoriList[] = $k['kategori']; }

if($kategoriAktif !== ''){
    $kategoriSafe = mysqli_real_escape_string($conn, $kategoriAktif);
    $data = mysqli_query($conn, "SELECT * FROM video_edukasi WHERE kategori = '$kategoriSafe' ORDER BY id_video DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM video_edukasi ORDER BY id_video DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Video Edukasi – RS Grin Medika</title>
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
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php" class="active"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Video Edukasi</h1><p>Tonton video edukasi kesehatan langsung di sini</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;">dr. <?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Dokter</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <?php if(count($kategoriList) > 0): ?>
        <div class="video-kategori-filter">
            <a href="edukasi.php" class="<?= $kategoriAktif==='' ? 'active' : '' ?>">Semua</a>
            <?php foreach($kategoriList as $k): ?>
            <a href="edukasi.php?kategori=<?= urlencode($k) ?>" class="<?= $kategoriAktif===$k ? 'active' : '' ?>"><?= htmlspecialchars($k) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if(mysqli_num_rows($data) > 0): ?>
        <div class="video-grid">
            <?php while($v = mysqli_fetch_assoc($data)): ?>
            <div class="video-card">
                <div class="video-thumb-wrap">
                    <iframe src="https://www.youtube.com/embed/<?= urlencode($v['youtube_id']) ?>" title="<?= htmlspecialchars($v['judul']) ?>" allowfullscreen loading="lazy"></iframe>
                </div>
                <div class="video-card-body">
                    <h4><?= htmlspecialchars($v['judul']) ?></h4>
                    <p><?= htmlspecialchars($v['deskripsi']) ?></p>
                    <span class="badge badge-blue" style="margin-top:10px;width:fit-content;">🏷️ <?= htmlspecialchars($v['kategori']) ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="card"><div class="card-body" style="text-align:center;padding:48px;color:#94a3b8;">
            <div style="font-size:40px;margin-bottom:10px;">📭</div>
            <div style="font-weight:600;">Belum ada video edukasi tersedia</div>
        </div></div>
        <?php endif; ?>
    </div>
</div>
</body></html>
