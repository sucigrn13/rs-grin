<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

$dokter_user_id = intval($_SESSION['id']);
$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = $dokter_user_id");
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;

$today = date('Y-m-d');
$sedangDilayani = null;
$daftarAntrian = null;

if($dokterRow){
    $id_dokter = intval($dokterRow['id_dokter']);

    $sdq = mysqli_query($conn, "SELECT a.*, p.nama as nama_pasien, p.nik FROM antrian a
        JOIN pasien p ON a.pasien_id = p.id_pasien
        WHERE a.dokter_id = $id_dokter AND a.tanggal = '$today' AND a.status = 'dipanggil'
        ORDER BY a.id_antrian DESC LIMIT 1");
    $sedangDilayani = $sdq ? mysqli_fetch_assoc($sdq) : null;

    $daftarAntrian = mysqli_query($conn, "SELECT a.*, p.nama as nama_pasien, p.nik FROM antrian a
        JOIN pasien p ON a.pasien_id = p.id_pasien
        WHERE a.dokter_id = $id_dokter AND a.tanggal = '$today'
        ORDER BY FIELD(a.status,'dipanggil','menunggu','selesai','batal'), a.nomor_antrian ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antrian – RS Grin Medika</title>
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
        <a href="antrian.php" class="active"><span class="nav-icon">🎫</span> Antrian Hari Ini</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat & Rujukan</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Antrian Hari Ini</h1><p>Panggil dan kelola giliran pasien</p></div>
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

        <?php if(!$dokterRow): ?>
        <div class="card">
            <div class="card-body" style="text-align:center;padding:48px;color:#94a3b8;">
                <div style="font-size:40px;margin-bottom:12px;">📭</div>
                <div style="font-weight:600;">Akun dokter Anda belum ditautkan oleh admin</div>
                <div style="font-size:13px;margin-top:6px;">Hubungi admin untuk melengkapi data dokter agar antrian bisa dikelola.</div>
            </div>
        </div>
        <?php else: ?>

        <!-- Nomor sedang dilayani -->
        <div style="background:linear-gradient(135deg,#047857,#10b981);border-radius:20px;padding:28px;color:white;text-align:center;box-shadow:0 10px 32px rgba(5,150,105,0.3);margin-bottom:22px;">
            <div style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;opacity:0.85;font-weight:700;">Sedang Dilayani</div>
            <?php if($sedangDilayani): ?>
            <div style="font-size:58px;font-weight:800;line-height:1.1;margin:6px 0;">#<?= str_pad($sedangDilayani['nomor_antrian'],3,'0',STR_PAD_LEFT); ?></div>
            <div style="font-size:15px;opacity:0.95;"><?= htmlspecialchars($sedangDilayani['nama_pasien']); ?> &middot; <?= htmlspecialchars($sedangDilayani['nik']); ?></div>
            <div style="margin-top:16px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
                <a href="../dokter/pemeriksaan.php?id=<?= $sedangDilayani['pasien_id']; ?>&antrian_id=<?= $sedangDilayani['id_antrian']; ?>" class="btn" style="background:white;color:#047857;font-weight:700;">🩺 Periksa Sekarang</a>
                <a href="proses_antrian.php?id=<?= $sedangDilayani['id_antrian']; ?>&aksi=selesai" class="btn" style="background:rgba(255,255,255,0.2);color:white;" onclick="return confirm('Tandai antrian ini selesai tanpa mencatat pemeriksaan?')">✔️ Tandai Selesai</a>
            </div>
            <?php else: ?>
            <div style="font-size:20px;font-weight:700;margin:14px 0 4px;opacity:0.9;">Belum ada pasien yang dipanggil</div>
            <?php
                $nextRes = mysqli_query($conn, "SELECT id_antrian FROM antrian WHERE dokter_id = $id_dokter AND tanggal = '$today' AND status = 'menunggu' ORDER BY nomor_antrian ASC LIMIT 1");
                $next = $nextRes ? mysqli_fetch_assoc($nextRes) : null;
            ?>
            <?php if($next): ?>
            <a href="proses_antrian.php?id=<?= $next['id_antrian']; ?>&aksi=panggil" class="btn" style="background:white;color:#047857;font-weight:700;margin-top:8px;">🔔 Panggil Nomor Berikutnya</a>
            <?php else: ?>
            <div style="font-size:13px;opacity:0.8;margin-top:8px;">Tidak ada pasien dalam antrian hari ini</div>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header"><h3>🎫 Daftar Antrian Hari Ini</h3></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead><tr><th>No. Antrian</th><th>Nama Pasien</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php $has=false; while($r = mysqli_fetch_assoc($daftarAntrian)): $has=true; ?>
                <tr>
                    <td><strong style="font-family:monospace;">#<?= str_pad($r['nomor_antrian'],3,'0',STR_PAD_LEFT); ?></strong></td>
                    <td><strong><?= htmlspecialchars($r['nama_pasien']); ?></strong><br><span style="font-size:11px;color:#94a3b8;"><?= htmlspecialchars($r['nik']); ?></span></td>
                    <td style="max-width:180px;"><?= htmlspecialchars($r['keluhan'] ?: '-'); ?></td>
                    <td>
                        <?php
                        $badgeMap = ['menunggu'=>'badge-yellow','dipanggil'=>'badge-green','selesai'=>'badge-blue','batal'=>'badge-purple'];
                        $cls = $badgeMap[$r['status']] ?? 'badge-yellow';
                        ?>
                        <span class="badge <?= $cls; ?>"><?= ucfirst($r['status']); ?></span>
                    </td>
                    <td>
                        <?php if($r['status'] == 'menunggu'): ?>
                        <a href="proses_antrian.php?id=<?= $r['id_antrian']; ?>&aksi=panggil" class="btn btn-sm btn-primary">🔔 Panggil</a>
                        <?php elseif($r['status'] == 'dipanggil'): ?>
                        <a href="pemeriksaan.php?id=<?= $r['pasien_id']; ?>&antrian_id=<?= $r['id_antrian']; ?>" class="btn btn-sm btn-success">🩺 Periksa</a>
                        <?php else: ?>
                        <span style="color:#94a3b8;font-size:12px;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:40px;margin-bottom:10px;">📭</div>Belum ada antrian hari ini</td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</body></html>
