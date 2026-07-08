<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$id = intval($_GET['id'] ?? 0);
$p = null;
if($id > 0){
    $res = mysqli_query($conn, "SELECT * FROM pasien WHERE id_pasien = " . $id);
    if($res){ $p = mysqli_fetch_assoc($res); }
}
if(!$p){ header("Location: pasien.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pasien – RS Grin Medika</title>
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
            <div><h1>Edit Pasien</h1><p>Ubah data pasien: <?= htmlspecialchars($p['nama']) ?></p></div>
        </div>
        <div class="topbar-right">
            <a href="pasien.php" class="btn btn-outline btn-sm">← Kembali</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header"><h3>✏️ Form Edit Pasien</h3></div>
            <div class="card-body">
                <?php if(isset($_GET['success'])): ?>
                <script>alert("✅ Data pasien berhasil diperbarui!");</script>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                <script>alert("⚠️ <?= $_GET['error']==='nik' ? 'NIK sudah dipakai pasien lain.' : ($_GET['error']==='hp' ? 'Nomor HP hanya boleh angka, maksimal 12 digit.' : 'Semua field wajib diisi.') ?>");</script>
                <?php endif; ?>
                <form action="update_pasien.php" method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($p['id_pasien']) ?>">
                    <div class="form-group">
                        <label class="form-label">NIK <span style="color:#ef4444">*</span></label>
                        <input type="text" name="nik" value="<?= htmlspecialchars($p['nik']) ?>" required maxlength="16" pattern="[0-9]{16}" title="NIK harus 16 digit angka">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap <span style="color:#ef4444">*</span></label>
                        <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']) ?>" required>
                        <small style="color:#94a3b8;font-size:12px;">Nama juga akan diperbarui pada akun login pasien terkait.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="Laki-laki" <?= $p['jenis_kelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $p['jenis_kelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" value="<?= htmlspecialchars($p['no_hp']) ?>" maxlength="12" pattern="[0-9]{9,12}" title="Nomor HP maksimal 12 digit angka" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="pasien.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
