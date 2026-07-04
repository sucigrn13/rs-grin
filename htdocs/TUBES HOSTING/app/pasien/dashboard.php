<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }

// Cek apakah pasien punya antrian aktif hari ini
$user_id = intval($_SESSION['id']);
$today = date('Y-m-d');
$antrianAktif = null;
$pasienRes = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE user_id = $user_id");
$pasienRow = $pasienRes ? mysqli_fetch_assoc($pasienRes) : null;
if($pasienRow){
    $id_pasien = intval($pasienRow['id_pasien']);
    $aq = mysqli_query($conn, "SELECT a.*, u.nama as nama_dokter FROM antrian a
        JOIN dokter d ON a.dokter_id = d.id_dokter
        JOIN users u ON d.user_id = u.id
        WHERE a.pasien_id = $id_pasien AND a.tanggal = '$today' AND a.status IN ('menunggu','dipanggil')
        ORDER BY a.id_antrian DESC LIMIT 1");
    $antrianAktif = $aq ? mysqli_fetch_assoc($aq) : null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Pasien – RS Grin Medika</title>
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
        <a href="dashboard.php" class="active"><span class="nav-icon">🏠</span> Beranda</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Ambil Antrian</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Beranda</h1><p>Portal Pasien RS Grin Medika</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div>
                    <div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div>
                    <div style="font-size:11px;color:#64748b;">Pasien</div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">

        <?php if(!empty($_SESSION['previous_login'])): ?>
        <script>alert("🍪 Login terakhir Anda: " + <?= json_encode($_SESSION['previous_login']) ?> + " (tersimpan lewat cookie)");</script>
        <?php endif; ?>

        <div class="welcome-banner">
            <div class="banner-content">
                <div class="eyebrow">Selamat Datang</div>
                <h2>Halo, <?= $_SESSION['nama']; ?>! 🌟</h2>
                <p>Semoga Anda selalu dalam keadaan sehat. Pantau riwayat kesehatan Anda di sini.</p>
            </div>
            <div class="banner-emoji">❤️</div>
        </div>

        <?php if($antrianAktif): ?>
        <div style="background:linear-gradient(135deg,#047857,#10b981);border-radius:18px;padding:22px 26px;color:white;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;margin-bottom:22px;box-shadow:0 10px 32px rgba(5,150,105,0.25);">
            <div>
                <div style="font-size:11px;letter-spacing:1px;text-transform:uppercase;opacity:0.85;font-weight:700;">Antrian Anda Hari Ini</div>
                <div style="font-size:34px;font-weight:800;line-height:1.2;">#<?= str_pad($antrianAktif['nomor_antrian'],3,'0',STR_PAD_LEFT); ?></div>
                <div style="font-size:13px;opacity:0.9;">dr. <?= htmlspecialchars($antrianAktif['nama_dokter']); ?> &middot; <?= $antrianAktif['status']=='dipanggil' ? '🔔 Giliran Anda sekarang!' : '⏳ Menunggu giliran'; ?></div>
            </div>
            <a href="antrian.php" class="btn" style="background:rgba(255,255,255,0.2);color:white;">Lihat Detail →</a>
        </div>
        <?php endif; ?>

        <!-- Info RS -->
        <div class="rs-profile-card" style="margin-bottom:22px;">
            <div class="rs-profile-header">
                <h3>🏥 RS Grin Medika — Layanan Unggulan</h3>
                <p>Kami melayani kesehatan Anda dengan sepenuh hati, 24 jam sehari</p>
            </div>
            <div class="rs-profile-stats">
                <div class="rs-profile-stat">
                    <div class="n">24<span>h</span></div>
                    <div class="l">IGD Siaga</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">50<span>+</span></div>
                    <div class="l">Dokter Ahli</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">15<span>+</span></div>
                    <div class="l">Poli Klinik</div>
                </div>
                <div class="rs-profile-stat">
                    <div class="n">100<span>%</span></div>
                    <div class="l">Komitmen Kami</div>
                </div>
            </div>
        </div>

        <div class="quick-actions" style="grid-template-columns:1fr 1fr 1fr;">
            <a href="antrian.php" class="quick-action">
                <div class="qa-icon">🎫</div><p><?= $antrianAktif ? 'Lihat Antrian' : 'Ambil Antrian'; ?></p>
            </a>
            <a href="riwayat.php" class="quick-action">
                <div class="qa-icon">📋</div><p>Riwayat Pemeriksaan</p>
            </a>
            <a href="prorfil.php" class="quick-action">
                <div class="qa-icon">👤</div><p>Profil Saya</p>
            </a>
        </div>

        <!-- Tips Kesehatan -->
        <div class="card">
            <div class="card-header"><h3>💡 Tips Kesehatan Harian</h3></div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="tip-card" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-radius:14px;">
                        <div class="tip-icon">💧</div>
                        <strong style="color:#15803d;">Minum Air Cukup</strong>
                        <p>Konsumsi 8 gelas air per hari untuk menjaga tubuh tetap terhidrasi.</p>
                    </div>
                    <div class="tip-card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:14px;">
                        <div class="tip-icon">🏃</div>
                        <strong style="color:#1d4ed8;">Olahraga Rutin</strong>
                        <p>Aktivitas fisik 30 menit setiap hari menjaga jantung tetap sehat.</p>
                    </div>
                    <div class="tip-card" style="background:linear-gradient(135deg,#fffbeb,#fef3c7);border-radius:14px;">
                        <div class="tip-icon">🥗</div>
                        <strong style="color:#a16207;">Makan Bergizi</strong>
                        <p>Konsumsi sayur dan buah-buahan setiap hari untuk imunitas optimal.</p>
                    </div>
                    <div class="tip-card" style="background:linear-gradient(135deg,#faf5ff,#ede9fe);border-radius:14px;">
                        <div class="tip-icon">😴</div>
                        <strong style="color:#7e22ce;">Istirahat Cukup</strong>
                        <p>Tidur 7–8 jam per malam untuk memulihkan energi dan menjaga daya tahan tubuh.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</body></html>
