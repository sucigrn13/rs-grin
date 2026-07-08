<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
// Ambil daftar users dengan role dokter yang belum ada di tabel dokter
$users_dokter = mysqli_query($conn, "SELECT u.id, u.nama, u.username FROM users u WHERE u.role='dokter' AND u.id NOT IN (SELECT user_id FROM dokter)");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Dokter – RS Grin Medika</title>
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
        <a href="dokter.php" class="active"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
            <div><h1>Tambah Dokter</h1><p>Daftarkan dokter baru ke sistem</p></div>
        </div>
        <div class="topbar-right">
            <a href="dokter.php" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header">
                <h3>👨‍⚕️ Form Data Dokter</h3>
            </div>
            <div class="card-body">
                <?php if(isset($_GET['success'])): ?>
                <script>alert("✅ Dokter berhasil ditambahkan!");</script>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                <script>alert("⚠️ <?= $_GET['error']==='kode' ? 'Kode dokter sudah dipakai, gunakan kode lain.' : ($_GET['error']==='hp' ? 'Nomor HP hanya boleh angka, maksimal 12 digit.' : 'Terjadi kesalahan, pastikan semua data wajib terisi dan user dokter dipilih dengan benar.') ?>");</script>
                <?php endif; ?>
                <form action="simpan_dokter.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Kode Dokter <span style="color:#ef4444">*</span></label>
                        <input type="text" name="kode_dokter" placeholder="Contoh: DR001" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">User Dokter (dari tabel users) <span style="color:#ef4444">*</span></label>
                        <?php if(mysqli_num_rows($users_dokter) > 0): ?>
                        <select name="user_id" required>
                            <option value="">-- Pilih User Dokter --</option>
                            <?php while($u = mysqli_fetch_assoc($users_dokter)): ?>
                            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama']) ?> (<?= htmlspecialchars($u['username']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                        <?php else: ?>
                        <div class="alert alert-error" style="margin-bottom:0">Tidak ada user dengan role dokter yang belum terdaftar. <a href="../auth/register.php" style="color:inherit;font-weight:700;">Daftar user baru</a></div>
                        <input type="hidden" name="user_id" value="">
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Spesialis</label>
                        <input type="text" name="spesialis" placeholder="Contoh: Umum, Penyakit Dalam, Bedah, dll">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" maxlength="12" pattern="[0-9]{9,12}" title="Nomor HP maksimal 12 digit angka" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Dokter</button>
                        <a href="dokter.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
