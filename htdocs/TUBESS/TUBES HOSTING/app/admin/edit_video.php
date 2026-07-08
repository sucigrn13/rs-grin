<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$id = intval($_GET['id'] ?? 0);
$res = mysqli_query($conn, "SELECT * FROM video_edukasi WHERE id_video = $id");
$v = $res ? mysqli_fetch_assoc($res) : null;
if(!$v){ header("Location: video.php"); exit; }

$kategoriList = ['Pencegahan Penyakit','Gizi & Nutrisi','Kesehatan Ibu & Anak','Pertolongan Pertama','Kesehatan Mental','Gaya Hidup Sehat','Umum'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Video – RS Grin Medika</title>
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
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
            <div><h1>Edit Video</h1><p>Ubah data video: <?= htmlspecialchars($v['judul']) ?></p></div>
        </div>
        <div class="topbar-right">
            <a href="video.php" class="btn btn-outline btn-sm">← Kembali</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header"><h3>✏️ Form Edit Video</h3></div>
            <div class="card-body">
                <div style="margin-bottom:18px;border-radius:12px;overflow:hidden;aspect-ratio:16/9;background:#0f172a;">
                    <iframe src="https://www.youtube.com/embed/<?= urlencode($v['youtube_id']) ?>" style="width:100%;height:100%;border:0;" allowfullscreen></iframe>
                </div>
                <form action="update_video.php" method="POST">
                    <input type="hidden" name="id_video" value="<?= $v['id_video'] ?>">
                    <div class="form-group">
                        <label class="form-label">Judul Video <span style="color:#ef4444">*</span></label>
                        <input type="text" name="judul" value="<?= htmlspecialchars($v['judul']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Link atau ID YouTube <span style="color:#ef4444">*</span></label>
                        <input type="text" name="youtube_url" value="<?= htmlspecialchars($v['youtube_id']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori <span style="color:#ef4444">*</span></label>
                        <select name="kategori" required>
                            <?php foreach($kategoriList as $k): ?>
                            <option value="<?= htmlspecialchars($k) ?>" <?= $v['kategori']===$k ? 'selected' : '' ?>><?= htmlspecialchars($k) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi Singkat</label>
                        <textarea name="deskripsi"><?= htmlspecialchars($v['deskripsi']) ?></textarea>
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="video.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
