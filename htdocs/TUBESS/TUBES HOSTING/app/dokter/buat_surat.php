<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

$pasienList = mysqli_query($conn, "SELECT id_pasien, nama, nik FROM pasien ORDER BY nama ASC");
$preselect = intval($_GET['pasien_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Surat – RS Grin Medika</title>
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
        <a href="surat.php" class="active"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
            <div><h1>Buat Surat Baru</h1><p>Surat rujukan, keterangan sakit, atau keterangan sehat</p></div>
        </div>
        <div class="topbar-right">
            <a href="surat.php" class="btn btn-outline btn-sm">← Kembali ke Daftar</a>
        </div>
    </div>
    <div class="page-body" style="max-width:680px;">
        <?php if(isset($_GET['error'])): ?>
        <script>alert("⚠️ Terjadi kesalahan, pastikan pasien dipilih dan tanggal surat terisi.");</script>
        <?php endif; ?>
        <div class="card">
            <div class="card-header"><h3>📄 Form Surat</h3></div>
            <div class="card-body">
                <form action="simpan_surat.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Pasien <span style="color:#ef4444">*</span></label>
                        <?php if(mysqli_num_rows($pasienList) > 0): ?>
                        <select name="pasien_id" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php while($p = mysqli_fetch_assoc($pasienList)): ?>
                            <option value="<?= $p['id_pasien'] ?>" <?= $preselect===intval($p['id_pasien']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nama']) ?> (NIK: <?= htmlspecialchars($p['nik']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                        <?php else: ?>
                        <div class="alert alert-error" style="margin-bottom:0">Belum ada data pasien terdaftar.</div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jenis Surat <span style="color:#ef4444">*</span></label>
                        <select name="jenis" id="jenisSurat" required onchange="toggleFields()">
                            <option value="rujukan">📋 Surat Rujukan</option>
                            <option value="sakit">🛌 Surat Keterangan Sakit</option>
                            <option value="sehat">✔️ Surat Keterangan Sehat</option>
                        </select>
                    </div>

                    <div class="form-group" id="fieldTujuan">
                        <label class="form-label">Dirujuk Ke (RS / Dokter Spesialis Tujuan)</label>
                        <input type="text" name="tujuan" placeholder="Contoh: RS Harapan Bunda - Sp. Jantung">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Diagnosa</label>
                        <textarea name="diagnosa" placeholder="Diagnosa / kondisi pasien saat ini..."></textarea>
                    </div>

                    <div class="form-group" id="fieldIstirahat">
                        <label class="form-label">Lama Istirahat (hari)</label>
                        <input type="number" name="lama_istirahat" min="1" placeholder="Contoh: 3">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan / Isi Tambahan</label>
                        <textarea name="catatan" placeholder="Catatan tambahan untuk surat ini..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal Surat <span style="color:#ef4444">*</span></label>
                        <input type="date" name="tanggal_surat" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan & Terbitkan Surat</button>
                        <a href="surat.php" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function toggleFields(){
    const jenis = document.getElementById('jenisSurat').value;
    document.getElementById('fieldTujuan').style.display = (jenis === 'rujukan') ? 'block' : 'none';
    document.getElementById('fieldIstirahat').style.display = (jenis === 'sakit') ? 'block' : 'none';
}
toggleFields();
</script>
</body>
</html>
