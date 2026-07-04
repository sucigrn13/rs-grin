<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }

$id = intval($_GET['id'] ?? 0);
if($id <= 0){ die("Surat tidak ditemukan."); }

$res = mysqli_query($conn, "SELECT s.*, p.nama as nama_pasien, p.nik, p.jenis_kelamin, p.no_hp,
        u.nama as nama_dokter, d.spesialis, d.kode_dokter, d.user_id as dokter_user_id, p.user_id as pasien_user_id
    FROM surat s
    JOIN pasien p ON s.pasien_id = p.id_pasien
    JOIN dokter d ON s.dokter_id = d.id_dokter
    JOIN users u ON d.user_id = u.id
    WHERE s.id_surat = $id");
$s = $res ? mysqli_fetch_assoc($res) : null;

if(!$s){ die("Surat tidak ditemukan."); }

// ===== Cek hak akses =====
$role = $_SESSION['role'];
$boleh = false;
if($role === 'admin'){
    $boleh = true;
} elseif($role === 'dokter' && intval($s['dokter_user_id']) === intval($_SESSION['id'])){
    $boleh = true;
} elseif($role === 'pasien' && intval($s['pasien_user_id']) === intval($_SESSION['id'])){
    $boleh = true;
}
if(!$boleh){ die("Anda tidak memiliki akses untuk melihat surat ini."); }

$judulSurat = ['rujukan' => 'SURAT RUJUKAN', 'sakit' => 'SURAT KETERANGAN SAKIT', 'sehat' => 'SURAT KETERANGAN SEHAT'][$s['jenis']] ?? 'SURAT';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($judulSurat) ?> – <?= htmlspecialchars($s['nama_pasien']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans', Arial, sans-serif; }
body{ background:#e5e7eb; padding:30px 14px; }
.surat-print-page{
    max-width:780px; margin:0 auto; background:white; padding:50px 56px;
    box-shadow:0 10px 40px rgba(0,0,0,0.15); border-radius:4px; color:#0f172a;
}
.kop{ display:flex; align-items:center; gap:16px; border-bottom:4px double #065f46; padding-bottom:16px; margin-bottom:26px; }
.kop .icon{ font-size:44px; }
.kop h1{ font-size:20px; color:#065f46; letter-spacing:0.5px; }
.kop p{ font-size:11.5px; color:#475569; margin-top:2px; line-height:1.5; }
.judul{ text-align:center; margin-bottom:26px; }
.judul h2{ font-size:16px; text-decoration:underline; letter-spacing:1px; }
.judul p{ font-size:12px; color:#475569; margin-top:3px; }
.isi{ font-size:13.5px; line-height:1.9; text-align:justify; }
.data-table{ width:100%; margin:16px 0 20px; font-size:13px; }
.data-table td{ padding:3px 0; vertical-align:top; }
.data-table td:first-child{ width:190px; color:#334155; }
.data-table td:nth-child(2){ width:14px; }
.box-diagnosa{ background:#f0fdf4; border-left:4px solid #16a34a; padding:12px 16px; margin:16px 0; font-size:13px; border-radius:6px; }
.ttd{ margin-top:50px; display:flex; justify-content:flex-end; }
.ttd .kolom{ text-align:center; font-size:13px; width:240px; }
.ttd .space{ height:70px; }
.no-print{ max-width:780px; margin:0 auto 16px; display:flex; gap:10px; justify-content:flex-end; }
.btn-p{
    padding:10px 20px; border-radius:10px; font-size:13px; font-weight:700; text-decoration:none;
    cursor:pointer; border:none; display:inline-flex; align-items:center; gap:6px;
}
.btn-print{ background:#059669; color:white; }
.btn-back{ background:white; color:#334155; border:1.5px solid #cbd5e1; }
@media print { body{ background:white; padding:0; } }
</style>
</head>
<body>
<div class="no-print">
    <a href="javascript:void(0)" onclick="kembaliSurat()" class="btn-p btn-back">← Kembali</a>
    <button onclick="window.print()" class="btn-p btn-print">🖨️ Cetak / Simpan PDF</button>
</div>
<script>
function kembaliSurat(){
    // Halaman ini biasanya dibuka di tab baru (target="_blank"), jadi tidak selalu
    // punya riwayat untuk di-back. Kalau tab ini dibuka lewat tab lain, tutup saja;
    // kalau punya riwayat di tab yang sama, baru kembali ke halaman sebelumnya.
    if (window.opener && !window.opener.closed) {
        window.close();
    } else if (window.history.length > 1) {
        window.history.back();
    } else {
        window.close();
    }
}
</script>

<div class="surat-print-page">
    <div class="kop">
        <div class="icon">🏥</div>
        <div>
            <h1>RS GRIN MEDIKA</h1>
            <p>Jl. Sehat Sejahtera No. 1, Kota Medika &nbsp;|&nbsp; Telp: (021) 555-0192 &nbsp;|&nbsp; Email: info@rsgrinmedika.co.id</p>
        </div>
    </div>

    <div class="judul">
        <h2><?= htmlspecialchars($judulSurat) ?></h2>
        <p>Nomor: <?= htmlspecialchars($s['nomor_surat']) ?></p>
    </div>

    <div class="isi">
        <p>Yang bertanda tangan di bawah ini, dokter yang bertugas di RS Grin Medika, menerangkan bahwa:</p>

        <table class="data-table">
            <tr><td>Nama Pasien</td><td>:</td><td><strong><?= htmlspecialchars($s['nama_pasien']) ?></strong></td></tr>
            <tr><td>NIK</td><td>:</td><td><?= htmlspecialchars($s['nik']) ?></td></tr>
            <tr><td>Jenis Kelamin</td><td>:</td><td><?= htmlspecialchars($s['jenis_kelamin']) ?></td></tr>
            <?php if(!empty($s['no_hp'])): ?>
            <tr><td>No. HP</td><td>:</td><td><?= htmlspecialchars($s['no_hp']) ?></td></tr>
            <?php endif; ?>
        </table>

        <?php if($s['jenis'] === 'rujukan'): ?>
            <p>Telah diperiksa di RS Grin Medika dan berdasarkan hasil pemeriksaan, pasien tersebut <strong>dirujuk untuk mendapatkan penanganan lebih lanjut ke:</strong></p>
            <div class="box-diagnosa"><strong>🏥 Tujuan Rujukan:</strong> <?= htmlspecialchars($s['tujuan'] ?: '-') ?></div>
            <?php if(!empty($s['diagnosa'])): ?>
            <div class="box-diagnosa"><strong>🔬 Diagnosa / Kondisi:</strong> <?= nl2br(htmlspecialchars($s['diagnosa'])) ?></div>
            <?php endif; ?>

        <?php elseif($s['jenis'] === 'sakit'): ?>
            <p>Berdasarkan hasil pemeriksaan, pasien tersebut dinyatakan perlu istirahat guna pemulihan kesehatan selama:</p>
            <div class="box-diagnosa"><strong>🛌 Lama Istirahat:</strong> <?= intval($s['lama_istirahat']) ?> hari, terhitung sejak tanggal <?= date('d F Y', strtotime($s['tanggal_surat'])) ?></div>
            <?php if(!empty($s['diagnosa'])): ?>
            <div class="box-diagnosa"><strong>🔬 Diagnosa:</strong> <?= nl2br(htmlspecialchars($s['diagnosa'])) ?></div>
            <?php endif; ?>

        <?php else: ?>
            <p>Berdasarkan hasil pemeriksaan kesehatan, pasien tersebut dinyatakan dalam kondisi:</p>
            <div class="box-diagnosa"><strong>✔️ Kondisi:</strong> Sehat dan tidak ditemukan gangguan kesehatan yang berarti pada saat pemeriksaan.</div>
            <?php if(!empty($s['diagnosa'])): ?>
            <div class="box-diagnosa"><strong>🔬 Catatan Pemeriksaan:</strong> <?= nl2br(htmlspecialchars($s['diagnosa'])) ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if(!empty($s['catatan'])): ?>
        <p style="margin-top:14px;"><strong>Catatan tambahan:</strong> <?= nl2br(htmlspecialchars($s['catatan'])) ?></p>
        <?php endif; ?>

        <p style="margin-top:16px;">Demikian surat ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd">
        <div class="kolom">
            <p>Kota Medika, <?= date('d F Y', strtotime($s['tanggal_surat'])) ?></p>
            <p>Dokter yang memeriksa,</p>
            <div class="space"></div>
            <p><strong>dr. <?= htmlspecialchars($s['nama_dokter']) ?></strong></p>
            <p style="font-size:11.5px;color:#64748b;">
                <?= htmlspecialchars($s['spesialis'] ?: 'Dokter Umum') ?> &middot; Kode: <?= htmlspecialchars($s['kode_dokter']) ?>
            </p>
        </div>
    </div>
</div>
</body>
</html>
