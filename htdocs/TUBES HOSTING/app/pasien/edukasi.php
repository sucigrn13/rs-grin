<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "pasien"){ die("Akses ditolak"); }

$kategoriAktif = trim($_GET['kategori'] ?? '');
$kategoriListRes = mysqli_query($conn, "SELECT DISTINCT kategori FROM video_edukasi ORDER BY kategori ASC");
$kategoriList = [];
while($k = mysqli_fetch_assoc($kategoriListRes)){ $kategoriList[] = $k['kategori']; }

if($kategoriAktif !== ''){
    $kategoriSafe = mysqli_real_escape_string($conn, $kategoriAktif);
    $data = mysqli_query($conn, "SELECT * FROM video_edukasi WHERE kategori = '$kategoriSafe' ORDER BY id_video DESC");
} else {
    $data = mysqli_query($conn, "SELECT * FROM video_edukasi ORDER BY id_video DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Video Edukasi – RS Grin Medika</title>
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
        <a href="antrian.php"><span class="nav-icon">🎫</span> Ambil Antrian</a>
        <a href="riwayat.php"><span class="nav-icon">📋</span> Riwayat Periksa</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Saya</a>
        <a href="edukasi.php" class="active"><span class="nav-icon">🎥</span> Video Edukasi</a>
        <a href="prorfil.php"><span class="nav-icon">👤</span> Profil Saya</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Video Edukasi</h1><p>Tonton video edukasi kesehatan langsung di sini</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Pasien</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card" style="margin-bottom:22px;">
            <div class="card-header"><h3>🔎 Cari & Putar Video Sendiri</h3></div>
            <div class="card-body">
                <p style="font-size:12.5px;color:#64748b;margin-bottom:14px;">Tempel link YouTube (atau ID videonya), atau ketik kata kunci lalu cari langsung di YouTube.</p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <input type="text" id="ownVideoInput" placeholder="Tempel link YouTube / ID video, atau ketik kata kunci..." style="flex:1;min-width:220px;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:13.5px;">
                    <button type="button" class="btn btn-primary" onclick="putarVideoSendiri()">▶️ Putar</button>
                    <button type="button" class="btn btn-outline" onclick="cariDiYoutube()">🔍 Cari di YouTube</button>
                </div>
                <div id="ownVideoResult" style="margin-top:16px;display:none;">
                    <div class="video-thumb-wrap" style="max-width:520px;border-radius:10px;">
                        <iframe id="ownVideoFrame" src="" title="Video pilihan Anda" allowfullscreen loading="lazy"></iframe>
                    </div>
                    <div id="ownVideoFallback" style="margin-top:8px;font-size:12px;color:#64748b;"></div>
                </div>
                <div id="ownVideoError" style="display:none;margin-top:12px;font-size:12.5px;color:#b91c1c;">⚠️ Link/ID YouTube tidak dikenali. Pastikan link yang ditempel benar, atau gunakan tombol "Cari di YouTube".</div>
            </div>
        </div>

        <?php if(count($kategoriList) > 0): ?>
        <div class="video-kategori-filter">
            <a href="edukasi.php" class="<?= $kategoriAktif==='' ? 'active' : '' ?>">Semua</a>
            <?php foreach($kategoriList as $k): ?>
            <a href="edukasi.php?kategori=<?= urlencode($k) ?>" class="<?= $kategoriAktif===$k ? 'active' : '' ?>"><?= htmlspecialchars($k) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if(mysqli_num_rows($data) > 0): ?>
        <div class="video-grid">
            <?php while($v = mysqli_fetch_assoc($data)): ?>
            <div class="video-card">
                <div class="video-thumb-wrap">
                    <iframe src="https://www.youtube.com/embed/<?= urlencode($v['youtube_id']) ?>" title="<?= htmlspecialchars($v['judul']) ?>" allowfullscreen loading="lazy"></iframe>
                </div>
                <div class="video-card-body">
                    <h4><?= htmlspecialchars($v['judul']) ?></h4>
                    <p><?= htmlspecialchars($v['deskripsi']) ?></p>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;gap:8px;">
                        <span class="badge badge-blue" style="width:fit-content;">🏷️ <?= htmlspecialchars($v['kategori']) ?></span>
                        <a href="https://www.youtube.com/watch?v=<?= urlencode($v['youtube_id']) ?>" target="_blank" rel="noopener" style="font-size:11.5px;font-weight:600;color:var(--primary);text-decoration:none;white-space:nowrap;">▶️ Buka di YouTube</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="card"><div class="card-body" style="text-align:center;padding:48px;color:#94a3b8;">
            <div style="font-size:40px;margin-bottom:10px;">📭</div>
            <div style="font-weight:600;">Belum ada video edukasi tersedia</div>
        </div></div>
        <?php endif; ?>
    </div>
</div>
<script>
function ekstrakYoutubeId(input){
    input = (input || '').trim();
    var m = input.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{6,15})/);
    if(m) return m[1];
    if(/^[A-Za-z0-9_-]{6,15}$/.test(input)) return input;
    return null;
}
function putarVideoSendiri(){
    var input = document.getElementById('ownVideoInput').value;
    var id = ekstrakYoutubeId(input);
    var resultBox = document.getElementById('ownVideoResult');
    var errorBox = document.getElementById('ownVideoError');
    if(!id){
        resultBox.style.display = 'none';
        errorBox.style.display = 'block';
        return;
    }
    errorBox.style.display = 'none';
    document.getElementById('ownVideoFrame').src = 'https://www.youtube.com/embed/' + encodeURIComponent(id);
    document.getElementById('ownVideoFallback').innerHTML = 'Video tidak muncul? <a href="https://www.youtube.com/watch?v=' + encodeURIComponent(id) + '" target="_blank" rel="noopener" style="color:var(--primary);font-weight:600;">Buka langsung di YouTube ▶️</a>';
    resultBox.style.display = 'block';
}
function cariDiYoutube(){
    var q = document.getElementById('ownVideoInput').value.trim();
    if(!q){ document.getElementById('ownVideoInput').focus(); return; }
    // Jika yang diketik adalah link/ID YouTube, langsung putar. Kalau kata kunci biasa, cari di YouTube.
    var id = ekstrakYoutubeId(q);
    if(id){ putarVideoSendiri(); return; }
    window.open('https://www.youtube.com/results?search_query=' + encodeURIComponent(q), '_blank', 'noopener');
}
document.getElementById('ownVideoInput').addEventListener('keydown', function(e){
    if(e.key === 'Enter'){ e.preventDefault(); putarVideoSendiri(); }
});
</script>
</body></html>
