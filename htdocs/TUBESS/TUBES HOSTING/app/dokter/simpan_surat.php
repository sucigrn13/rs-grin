<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: surat.php");
    exit;
}

$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = " . intval($_SESSION['id']));
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;

if(!$dokterRow){
    header("Location: surat.php?error=dokter_belum_terdaftar");
    exit;
}

$id_dokter    = intval($dokterRow['id_dokter']);
$pasien_id    = intval($_POST['pasien_id'] ?? 0);
$jenis        = in_array($_POST['jenis'] ?? '', ['rujukan','sakit','sehat']) ? $_POST['jenis'] : 'rujukan';
$tujuan       = trim($_POST['tujuan'] ?? '');
$diagnosa     = trim($_POST['diagnosa'] ?? '');
$catatan      = trim($_POST['catatan'] ?? '');
$lama         = intval($_POST['lama_istirahat'] ?? 0);
$tanggal      = $_POST['tanggal_surat'] ?? date('Y-m-d');

if($pasien_id <= 0 || $tanggal === ''){
    header("Location: buat_surat.php?error=1");
    exit;
}

$tujuan_safe   = mysqli_real_escape_string($conn, $tujuan);
$diagnosa_safe = mysqli_real_escape_string($conn, $diagnosa);
$catatan_safe  = mysqli_real_escape_string($conn, $catatan);
$tanggal_safe  = mysqli_real_escape_string($conn, $tanggal);

$sql = "INSERT INTO surat (nomor_surat, jenis, pasien_id, dokter_id, tujuan, diagnosa, catatan, lama_istirahat, tanggal_surat)
        VALUES ('TEMP', '$jenis', $pasien_id, $id_dokter, '$tujuan_safe', '$diagnosa_safe', '$catatan_safe', " . ($lama > 0 ? $lama : "NULL") . ", '$tanggal_safe')";

if(mysqli_query($conn, $sql)){
    $newId = mysqli_insert_id($conn);

    // Buat nomor surat resmi: 000X/PREFIX/RSGM/BULAN-ROMAWI/TAHUN
    $prefix = ['rujukan' => 'RJK', 'sakit' => 'SKS', 'sehat' => 'SKD'][$jenis];
    $romawi = ['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    $bulan  = (int) date('n', strtotime($tanggal));
    $tahun  = date('Y', strtotime($tanggal));
    $nomor  = str_pad($newId, 4, '0', STR_PAD_LEFT) . "/$prefix/RSGM/" . $romawi[$bulan] . "/$tahun";
    $nomor_safe = mysqli_real_escape_string($conn, $nomor);

    mysqli_query($conn, "UPDATE surat SET nomor_surat = '$nomor_safe' WHERE id_surat = $newId");

    header("Location: surat.php?success=Surat+berhasil+diterbitkan");
    exit;
} else {
    header("Location: buat_surat.php?error=1");
    exit;
}
