<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
$data = mysqli_query($conn,"SELECT * FROM video_edukasi ORDER BY id_video DESC");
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
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php" class="active"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Video Edukasi</h1><p>Kelola video edukasi kesehatan dari YouTube</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Administrator</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <?php if(isset($_GET['success'])): ?>
        <script>alert("✅ " + <?= json_encode($_GET['success']) ?>);</script>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
        <script>alert("⚠️ Terjadi kesalahan, pastikan link/ID YouTube valid dan semua field wajib terisi.");</script>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3>🎥 Daftar Video Edukasi</h3>
                <a href="tambah_video.php" class="btn btn-primary">➕ Tambah Video</a>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No</th><th>Thumbnail</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $no=1; $has=false; while($row = mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td style="color:#94a3b8;font-size:13px;"><?= $no++; ?></td>
                    <td><img src="https://img.youtube.com/vi/<?= urlencode($row['youtube_id']) ?>/mqdefault.jpg" alt="thumb" style="width:100px;border-radius:8px;display:block;"></td>
                    <td><strong><?= htmlspecialchars($row['judul']); ?></strong><br><span style="font-size:11.5px;color:#94a3b8;"><?= htmlspecialchars(mb_substr($row['deskripsi'],0,60)); ?><?= mb_strlen($row['deskripsi'])>60?'…':''; ?></span></td>
                    <td><span class="badge badge-blue"><?= htmlspecialchars($row['kategori']); ?></span></td>
                    <td>
                        <a href="https://www.youtube.com/watch?v=<?= urlencode($row['youtube_id']) ?>" target="_blank" class="btn btn-sm btn-outline">▶️ Tonton</a>
                        <a href="edit_video.php?id=<?= $row['id_video']; ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                        <a href="hapus_video.php?id=<?= $row['id_video']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus video ini?')">🗑️ Hapus</a>
                    </td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada video edukasi</div>
                    <a href="tambah_video.php" class="btn btn-primary" style="margin-top:16px;">➕ Tambah Video Pertama</a>
                </td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline">← Kembali ke Dashboard</a>
    </div>
</div>
</body></html>
