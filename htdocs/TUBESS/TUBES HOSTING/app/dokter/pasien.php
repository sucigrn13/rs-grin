<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

// Ambil id_dokter dari akun dokter yang sedang login (untuk cek status "sudah diperiksa")
$dokter_user_id = intval($_SESSION['id']);
$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = $dokter_user_id");
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;
$id_dokter_login = $dokterRow ? intval($dokterRow['id_dokter']) : 0;
$today = date('Y-m-d');

// Kumpulkan id pasien yang sudah diperiksa hari ini oleh dokter yang sedang login,
// beserta waktu pemeriksaan terakhirnya, untuk ditampilkan sebagai tanda ✅ di tabel.
$sudahDiperiksaHariIni = [];
if($id_dokter_login > 0){
    $chk = mysqli_query($conn, "SELECT pasien_id, MAX(created_at) as waktu FROM pemeriksaan
        WHERE dokter_id = $id_dokter_login AND tanggal = '$today' GROUP BY pasien_id");
    if($chk){
        while($c = mysqli_fetch_assoc($chk)){
            $sudahDiperiksaHariIni[intval($c['pasien_id'])] = $c['waktu'];
        }
    }
}

$data = mysqli_query($conn,"SELECT * FROM pasien ORDER BY id_pasien DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pasien – RS Grin Medika</title>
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
        <a href="pasien.php" class="active"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Data Pasien</h1><p>Pilih pasien untuk melakukan pemeriksaan</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;">dr. <?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Dokter</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <?php if(isset($_GET['success'])): ?>
        <script>alert("✅ " + <?= json_encode($_GET['success']) ?>);</script>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
        <script>alert("⚠️ <?php
            switch($_GET['error']){
                case 'pasien_tidak_ada': echo 'Data pasien tidak ditemukan.'; break;
                case 'dokter_belum_terdaftar': echo 'Akun dokter Anda belum ditautkan oleh admin ke data dokter, sehingga pemeriksaan belum bisa disimpan. Hubungi admin.'; break;
                default: echo 'Terjadi kesalahan, silakan coba lagi.';
            }
        ?>");</script>
        <?php endif; ?>
        <div class="card">
            <div class="card-header"><h3>🧑‍⚕️ Daftar Pasien</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No</th><th>NIK</th><th>Nama Pasien</th><th>Jenis Kelamin</th><th>No HP</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $no=1; $has=false; while($row=mysqli_fetch_assoc($data)): $has=true;
                    $idP = intval($row['id_pasien']);
                    $sudahPeriksa = isset($sudahDiperiksaHariIni[$idP]);
                ?>
                <tr>
                    <td style="color:#94a3b8;font-size:13px;"><?= $no++; ?></td>
                    <td><span style="font-family:monospace;font-size:12px;background:#f0fdf4;color:#065f46;padding:4px 8px;border-radius:6px;font-weight:600;"><?= htmlspecialchars($row['nik']); ?></span></td>
                    <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                    <td><span class="badge <?= $row['jenis_kelamin']=='Laki-laki'?'badge-blue':'badge-green'; ?>"><?= htmlspecialchars($row['jenis_kelamin']); ?></span></td>
                    <td><?= htmlspecialchars($row['no_hp']); ?></td>
                    <td>
                        <?php if($sudahPeriksa): ?>
                        <span class="badge badge-green" title="Diperiksa pukul <?= date('H:i', strtotime($sudahDiperiksaHariIni[$idP])); ?>">✅ Sudah Diperiksa</span>
                        <?php else: ?>
                        <span class="badge badge-yellow">⏳ Belum Diperiksa</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="pemeriksaan.php?id=<?= $row['id_pasien']; ?>" class="btn btn-sm btn-primary">🩺 <?= $sudahPeriksa ? 'Periksa Lagi' : 'Periksa'; ?></a>
                        <a href="buat_surat.php?pasien_id=<?= $row['id_pasien']; ?>" class="btn btn-sm btn-outline">📄 Buat Surat</a>
                    </td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="7" style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:40px;margin-bottom:10px;">📭</div>Belum ada data pasien</td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body></html>
