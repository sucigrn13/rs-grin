<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
// Ambil daftar users dengan role pasien yang belum punya data profil pasien
$users_pasien = mysqli_query($conn, "SELECT u.id, u.nama, u.username FROM users u WHERE u.role='pasien' AND u.id NOT IN (SELECT user_id FROM pasien WHERE user_id IS NOT NULL)");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Pasien – RS Grin Medika</title>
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
        <a href="pasien.php" class="active"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="dokter.php"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
            <div><h1>Tambah Pasien</h1><p>Lengkapi data profil untuk akun pasien yang sudah terdaftar</p></div>
        </div>
        <div class="topbar-right">
            <a href="pasien.php" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header">
                <h3>📋 Form Data Pasien</h3>
            </div>
            <div class="card-body">
                <?php if(isset($_GET['success'])): ?>
                <script>alert("✅ Pasien berhasil ditambahkan!");</script>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                <script>alert("⚠️ <?php
                    switch($_GET['error']){
                        case 'nik': echo 'NIK sudah terdaftar untuk pasien lain.'; break;
                        case 'user': echo 'Pilih akun pasien yang valid dan belum memiliki profil.'; break;
                        case 'hp': echo 'Nomor HP hanya boleh angka, maksimal 12 digit.'; break;
                        default: echo 'Terjadi kesalahan, pastikan semua data wajib terisi.';
                    }
                ?>");</script>
                <?php endif; ?>
                <div class="info-note" style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:11px 14px;font-size:12px;color:#15803d;margin-bottom:16px;line-height:1.6;">
                    💡 Pasien harus <strong>mendaftar akun</strong> terlebih dahulu lewat halaman <a href="../auth/register.php" style="color:inherit;font-weight:700;">Register</a> (pilih peran Pasien), baru admin melengkapi data profilnya di sini. Dengan begitu pasien bisa login dan melihat profil serta riwayat pemeriksaannya sendiri.
                </div>
                <form action="simpan_pasien.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Akun Pasien (dari tabel users) <span style="color:#ef4444">*</span></label>
                        <?php if(mysqli_num_rows($users_pasien) > 0): ?>
                        <select name="user_id" required>
                            <option value="">-- Pilih Akun Pasien --</option>
                            <?php while($u = mysqli_fetch_assoc($users_pasien)): ?>
                            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama']) ?> (<?= htmlspecialchars($u['username']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                        <?php else: ?>
                        <div class="alert alert-error" style="margin-bottom:0">Tidak ada akun pasien yang belum memiliki profil. <a href="../auth/register.php" style="color:inherit;font-weight:700;">Daftarkan akun pasien baru</a></div>
                        <input type="hidden" name="user_id" value="">
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK <span style="color:#ef4444">*</span></label>
                        <input type="text" name="nik" placeholder="Nomor Induk Kependudukan (16 digit)" required maxlength="16" pattern="[0-9]{16}" title="NIK harus 16 digit angka">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin <span style="color:#ef4444">*</span></label>
                        <select name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" maxlength="12" pattern="[0-9]{9,12}" title="Nomor HP maksimal 12 digit angka" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Pasien</button>
                        <a href="pasien.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
