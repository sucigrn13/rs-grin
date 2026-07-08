<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

$id_pasien = intval($_GET['id'] ?? 0);
$antrian_id = intval($_GET['antrian_id'] ?? 0);

// Query tanpa get_result() supaya kompatibel walau server tidak punya ekstensi mysqlnd
$p = null;
if($id_pasien > 0){
    $res = mysqli_query($conn, "SELECT * FROM pasien WHERE id_pasien = " . $id_pasien);
    if($res){
        $p = mysqli_fetch_assoc($res);
    }
}

if(!$p){
    header("Location: pasien.php?error=pasien_tidak_ada");
    exit;
}

$errorMsg = '';
if(isset($_GET['error'])){
    switch($_GET['error']){
        case 'kosong': $errorMsg = 'Keluhan pasien wajib diisi.'; break;
        case 'gagal':  $errorMsg = 'Gagal menyimpan pemeriksaan, silakan coba lagi.'; break;
        default:       $errorMsg = 'Terjadi kesalahan, silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Pemeriksaan – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.page-bg-image{
    position:fixed; inset:0; z-index:-2;
    background:
        linear-gradient(160deg, rgba(6,95,70,0.62) 0%, rgba(4,120,87,0.58) 45%, rgba(3,20,20,0.72) 100%),
        url('https://images.unsplash.com/photo-1495433923968-85c6751d2df6?w=1920&q=85&fit=crop&auto=format') center/cover no-repeat fixed;
}
.page-body-wrap{ position:relative; z-index:1; }
.alert-banner{
    padding:12px 16px;border-radius:12px;font-size:13px;margin-bottom:20px;
    display:flex;align-items:center;gap:8px;
}
.alert-banner.error{ background:#fef2f2; color:#b91c1c; border-left:4px solid #ef4444; }
.patient-card{
    margin-bottom:16px;background:linear-gradient(135deg,#ffffff,#f0fdf4);
    border:1.5px solid #86efac; box-shadow: 0 10px 32px rgba(6,95,70,0.16);
}
.periksa-form .form-group{ margin-bottom:14px; }
.periksa-form textarea{ min-height:56px; padding:10px 12px; }
.periksa-form textarea[name="keluhan"]{ min-height:64px; }
.periksa-form .form-row{
    display:grid; grid-template-columns:1fr 1fr; gap:14px;
}
@media (max-width:560px){
    .periksa-form .form-row{ grid-template-columns:1fr; }
}
</style>
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>
<div class="page-bg-image"></div>
<div class="sidebar">
    <div class="sidebar-logo"><div class="logo-wrap"><div class="logo-icon">🩺</div><h2>RS Grin Medika</h2><p>Portal Dokter</p></div></div>
    <nav>
        <div class="nav-label">Menu</div>
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Antrian Hari Ini</a>
        <a href="pasien.php" class="active"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content page-body-wrap">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left">
        <div><h1>Form Pemeriksaan</h1><p>Catat hasil pemeriksaan pasien</p></div>
    </div></div>
    <div class="page-body" style="max-width:680px;">
        <?php if($errorMsg): ?>
        <script>alert("⚠️ " + <?= json_encode($errorMsg) ?>);</script>
        <?php endif; ?>
        <div class="card patient-card">
            <div class="card-body" style="padding:20px;">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div style="width:52px;height:52px;background:#16a34a;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;">🧑</div>
                    <div>
                        <div style="font-size:11px;color:#15803d;font-weight:600;text-transform:uppercase;letter-spacing:1px;">Pasien</div>
                        <div style="font-size:20px;font-weight:800;color:#14532d;"><?= htmlspecialchars($p['nama'] ?? '-'); ?></div>
                        <div style="font-size:13px;color:#15803d;">NIK: <?= htmlspecialchars($p['nik'] ?? '-'); ?> &nbsp;|&nbsp; <?= htmlspecialchars($p['jenis_kelamin'] ?? '-'); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h3>📋 Form Pemeriksaan</h3></div>
            <div class="card-body">
                <form action="simpan_pemeriksaan.php" method="POST" class="periksa-form">
                    <input type="hidden" name="pasien_id" value="<?= htmlspecialchars($p['id_pasien']); ?>">
                    <input type="hidden" name="antrian_id" value="<?= htmlspecialchars($antrian_id); ?>">
                    <div class="form-group"><label class="form-label">🤒 Keluhan Pasien <span style="color:#ef4444">*</span></label><textarea name="keluhan" placeholder="Tuliskan keluhan utama pasien..." required></textarea></div>
                    <div class="form-row">
                        <div class="form-group"><label class="form-label">🔬 Diagnosa</label><textarea name="diagnosa" placeholder="Hasil diagnosa dokter..."></textarea></div>
                        <div class="form-group"><label class="form-label">💉 Tindakan</label><textarea name="tindakan" placeholder="Tindakan medis yang dilakukan..."></textarea></div>
                    </div>
                    <div class="form-group"><label class="form-label">💊 Resep Obat</label><textarea name="resep" placeholder="Nama obat, dosis, dan aturan pakai..."></textarea></div>
                    <div style="display:flex;gap:12px;margin-top:8px;">
                        <button type="submit" class="btn btn-primary">💾 Simpan Pemeriksaan</button>
                        <a href="<?= $antrian_id > 0 ? 'antrian.php' : 'pasien.php'; ?>" class="btn btn-outline">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body></html>
