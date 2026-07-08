<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT d.*, u.nama as nama_user FROM dokter d JOIN users u ON d.user_id=u.id WHERE d.id_dokter='".mysqli_real_escape_string($conn,$id)."'");
$p = mysqli_fetch_assoc($data);
if(!$p){ header("Location: dokter.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Dokter – RS Grin Medika</title>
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
            <div><h1>Edit Dokter</h1><p>Ubah data: dr. <?= htmlspecialchars($p['nama_user']) ?></p></div>
        </div>
        <div class="topbar-right">
            <a href="dokter.php" class="btn btn-outline btn-sm">← Kembali</a>
        </div>
    </div>
    <div class="page-body" style="max-width:640px;">
        <div class="card">
            <div class="card-header"><h3>✏️ Form Edit Dokter</h3></div>
            <div class="card-body">
                <?php if(isset($_GET['success'])): ?>
                <script>alert("✅ Data dokter berhasil diperbarui!");</script>
                <?php endif; ?>
                <?php if(isset($_GET['error'])): ?>
                <script>alert("⚠️ <?= $_GET['error']==='kode' ? 'Kode dokter sudah dipakai dokter lain.' : ($_GET['error']==='hp' ? 'Nomor HP hanya boleh angka, maksimal 12 digit.' : 'Semua field wajib diisi.') ?>");</script>
                <?php endif; ?>
                <div class="form-group">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" value="<?= htmlspecialchars($p['nama_user']) ?>" disabled style="background:#f8fafc;color:#64748b;">
                    <small style="color:#94a3b8;font-size:12px;">Nama diambil dari akun user. Edit di tabel users jika perlu.</small>
                </div>
                <form action="update_dokter.php" method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($p['id_dokter']) ?>">
                    <div class="form-group">
                        <label class="form-label">Kode Dokter <span style="color:#ef4444">*</span></label>
                        <input type="text" name="kode_dokter" value="<?= htmlspecialchars($p['kode_dokter']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Spesialis</label>
                        <input type="text" name="spesialis" value="<?= htmlspecialchars($p['spesialis']) ?>" placeholder="Contoh: Umum, Penyakit Dalam, Bedah">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" value="<?= htmlspecialchars($p['no_hp']) ?>" placeholder="08xxxxxxxxxx" maxlength="12" pattern="[0-9]{9,12}" title="Nomor HP maksimal 12 digit angka" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                    </div>
                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                        <a href="dokter.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
