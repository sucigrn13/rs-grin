<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Video – RS Grin Medika</title>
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
            <div><h1>Tambah Video Edukasi</h1><p>Tambahkan video edukasi kesehatan baru dari YouTube</p></div>
        </div>
        <div class="topbar-right">
            <a href="video.php" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header"><h3>🎥 Form Video Edukasi</h3></div>
            <div class="card-body">
                <form action="simpan_video.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Judul Video <span style="color:#ef4444">*</span></label>
                        <input type="text" name="judul" placeholder="Contoh: Pentingnya Cuci Tangan Pakai Sabun" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Link atau ID YouTube <span style="color:#ef4444">*</span></label>
                        <input type="text" name="youtube_url" placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx atau langsung ID-nya" required>
                        <div style="font-size:11.5px;color:#94a3b8;margin-top:5px;">Tempel link YouTube lengkap, link youtu.be, atau ID videonya saja — sistem akan otomatis mendeteksinya.</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kategori <span style="color:#ef4444">*</span></label>
                        <select name="kategori" required>
                            <option value="Pencegahan Penyakit">Pencegahan Penyakit</option>
                            <option value="Gizi & Nutrisi">Gizi &amp; Nutrisi</option>
                            <option value="Kesehatan Ibu & Anak">Kesehatan Ibu &amp; Anak</option>
                            <option value="Pertolongan Pertama">Pertolongan Pertama</option>
                            <option value="Kesehatan Mental">Kesehatan Mental</option>
                            <option value="Gaya Hidup Sehat">Gaya Hidup Sehat</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deskripsi Singkat</label>
                        <textarea name="deskripsi" placeholder="Ringkasan singkat isi video ini..."></textarea>
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Video</button>
                        <a href="video.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
