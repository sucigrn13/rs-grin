<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }

$user_id = intval($_SESSION['id']);
$pasienRes = mysqli_query($conn, "SELECT * FROM pasien WHERE user_id = $user_id");
$pasien = $pasienRes ? mysqli_fetch_assoc($pasienRes) : null;

$today = date('Y-m-d');
$antrianAktif = null;
$daftarDokter = mysqli_query($conn, "SELECT d.id_dokter, d.spesialis, u.nama FROM dokter d JOIN users u ON d.user_id = u.id ORDER BY u.nama ASC");

if($pasien){
    $id_pasien = intval($pasien['id_pasien']);
    $q = mysqli_query($conn, "SELECT a.*, u.nama as nama_dokter, d.spesialis
        FROM antrian a
        JOIN dokter d ON a.dokter_id = d.id_dokter
        JOIN users u ON d.user_id = u.id
        WHERE a.pasien_id = $id_pasien AND a.tanggal = '$today' AND a.status IN ('menunggu','dipanggil')
        ORDER BY a.id_antrian DESC LIMIT 1");
    $antrianAktif = $q ? mysqli_fetch_assoc($q) : null;

    if($antrianAktif){
        $dokter_id = intval($antrianAktif['dokter_id']);
        // posisi antrian: berapa yang masih menunggu dengan nomor lebih kecil
        $posQ = mysqli_query($conn, "SELECT COUNT(*) as total FROM antrian
            WHERE dokter_id = $dokter_id AND tanggal = '$today' AND status = 'menunggu'
            AND nomor_antrian < " . intval($antrianAktif['nomor_antrian']));
        $sisaDidepan = $posQ ? mysqli_fetch_assoc($posQ)['total'] : 0;

        $sedangQ = mysqli_query($conn, "SELECT nomor_antrian FROM antrian
            WHERE dokter_id = $dokter_id AND tanggal = '$today' AND status = 'dipanggil'
            ORDER BY id_antrian DESC LIMIT 1");
        $sedangDilayani = $sedangQ ? mysqli_fetch_assoc($sedangQ) : null;
    }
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
            <div class="logo-icon">🧑</div>
            <div><h2>RS Grin Medika</h2><div class="sub">Portal Pasien</div></div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu</div>
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Beranda</a>
        <a href="antrian.php" class="active"><span class="nav-icon">🎫</span> Ambil Antrian</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Antrian</h1><p>Ambil nomor antrian & pantau status Anda</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Pasien</div></div>
            </div>
        </div>
    </div>
    <div class="page-body" style="max-width:680px;">

        <?php if(isset($_GET['success'])): ?>
        <script>alert("✅ " + <?= json_encode($_GET['success']) ?>);</script>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
        <script>alert("⚠️ <?php
            switch($_GET['error']){
                case 'profil': echo 'Profil pasien Anda belum dilengkapi admin, sehingga belum bisa ambil antrian. Hubungi admin.'; break;
                case 'dokter': echo 'Silakan pilih dokter tujuan.'; break;
                case 'aktif': echo 'Anda masih memiliki antrian aktif hari ini.'; break;
                default: echo 'Terjadi kesalahan, silakan coba lagi.';
            }
        ?>");</script>
        <?php endif; ?>

        <?php if(!$pasien): ?>
        <div class="card">
            <div class="card-body" style="text-align:center;padding:48px;color:#94a3b8;">
                <div style="font-size:40px;margin-bottom:12px;">📭</div>
                <div style="font-weight:600;">Profil pasien Anda belum dilengkapi</div>
                <div style="font-size:13px;margin-top:6px;">Hubungi administrator untuk melengkapi data Anda sebelum bisa mengambil antrian.</div>
            </div>
        </div>

        <?php elseif($antrianAktif): ?>
        <!-- Kartu nomor antrian aktif -->
        <div style="background:linear-gradient(135deg,#047857,#10b981);border-radius:20px;padding:32px;color:white;text-align:center;box-shadow:0 10px 32px rgba(5,150,105,0.3);margin-bottom:20px;">
            <div style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;opacity:0.85;font-weight:700;">Nomor Antrian Anda</div>
            <div style="font-size:64px;font-weight:800;line-height:1.1;margin:8px 0;">#<?= str_pad($antrianAktif['nomor_antrian'], 3, '0', STR_PAD_LEFT); ?></div>
            <div style="font-size:14px;opacity:0.9;">dr. <?= htmlspecialchars($antrianAktif['nama_dokter']); ?> &middot; <?= htmlspecialchars($antrianAktif['spesialis'] ?: 'Umum'); ?></div>
            <div style="margin-top:16px;">
                <?php if($antrianAktif['status'] == 'dipanggil'): ?>
                <span style="background:rgba(255,255,255,0.25);padding:8px 18px;border-radius:100px;font-weight:700;font-size:14px;">🔔 Giliran Anda! Silakan menuju ruang dokter</span>
                <?php else: ?>
                <span style="background:rgba(255,255,255,0.18);padding:8px 18px;border-radius:100px;font-weight:600;font-size:13px;">⏳ Menunggu &middot; <?= $sisaDidepan; ?> pasien lagi di depan Anda</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>ℹ️ Status Layanan Saat Ini</h3></div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Nomor sedang dilayani</span>
                    <span class="info-val"><?= $sedangDilayani ? '#'.str_pad($sedangDilayani['nomor_antrian'],3,'0',STR_PAD_LEFT) : '— belum ada'; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Keluhan yang dicatat</span>
                    <span class="info-val"><?= htmlspecialchars($antrianAktif['keluhan'] ?: '-'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="badge <?= $antrianAktif['status']=='dipanggil'?'badge-green':'badge-yellow'; ?>"><?= ucfirst($antrianAktif['status']); ?></span>
                </div>
            </div>
        </div>

        <?php if($antrianAktif['status'] == 'menunggu'): ?>
        <a href="batal_antrian.php?id=<?= $antrianAktif['id_antrian']; ?>" class="btn btn-outline" style="margin-top:16px;color:#ef4444;border-color:#fecaca;" onclick="return confirm('Batalkan antrian Anda?')">✕ Batalkan Antrian</a>
        <?php endif; ?>

        <?php else: ?>
        <!-- Form ambil antrian baru -->
        <div class="card">
            <div class="card-header"><h3>🎫 Ambil Nomor Antrian</h3></div>
            <div class="card-body">
                <?php if(mysqli_num_rows($daftarDokter) > 0): ?>
                <form action="ambil_antrian.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Pilih Dokter Tujuan <span style="color:#ef4444">*</span></label>
                        <select name="dokter_id" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php while($d = mysqli_fetch_assoc($daftarDokter)): ?>
                            <option value="<?= $d['id_dokter']; ?>">dr. <?= htmlspecialchars($d['nama']); ?> — <?= htmlspecialchars($d['spesialis'] ?: 'Umum'); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keluhan Singkat (opsional)</label>
                        <textarea name="keluhan" placeholder="Contoh: demam, batuk 3 hari..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">🎫 Ambil Nomor Antrian</button>
                </form>
                <?php else: ?>
                <div style="text-align:center;padding:24px;color:#94a3b8;">
                    <div style="font-size:36px;margin-bottom:10px;">🩺</div>
                    Belum ada dokter yang terdaftar. Silakan coba lagi nanti.
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <a href="dashboard.php" class="btn btn-outline" style="margin-top:16px;">← Kembali ke Beranda</a>
    </div>
</div>
</body></html>
