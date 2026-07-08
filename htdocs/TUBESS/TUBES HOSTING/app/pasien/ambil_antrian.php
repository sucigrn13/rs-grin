<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "pasien"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: antrian.php");
    exit;
}

$user_id = intval($_SESSION['id']);
$dokter_id = intval($_POST['dokter_id'] ?? 0);
$keluhan = mysqli_real_escape_string($conn, trim($_POST['keluhan'] ?? ''));
$today = date('Y-m-d');

// Pastikan profil pasien sudah dilengkapi admin
$pasienRes = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE user_id = $user_id");
$pasien = $pasienRes ? mysqli_fetch_assoc($pasienRes) : null;
if(!$pasien){
    header("Location: antrian.php?error=profil");
    exit;
}
$id_pasien = intval($pasien['id_pasien']);

if($dokter_id <= 0){
    header("Location: antrian.php?error=dokter");
    exit;
}

// Pastikan dokter valid
$cekDokter = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE id_dokter = $dokter_id");
if(!$cekDokter || mysqli_num_rows($cekDokter) === 0){
    header("Location: antrian.php?error=dokter");
    exit;
}

// Pastikan pasien belum punya antrian aktif hari ini
$cekAktif = mysqli_query($conn, "SELECT id_antrian FROM antrian
    WHERE pasien_id = $id_pasien AND tanggal = '$today' AND status IN ('menunggu','dipanggil')");
if($cekAktif && mysqli_num_rows($cekAktif) > 0){
    header("Location: antrian.php?error=aktif");
    exit;
}

// Hitung nomor antrian berikutnya untuk dokter ini hari ini
$nomorRes = mysqli_query($conn, "SELECT MAX(nomor_antrian) as maxno FROM antrian
    WHERE dokter_id = $dokter_id AND tanggal = '$today'");
$maxNo = $nomorRes ? intval(mysqli_fetch_assoc($nomorRes)['maxno']) : 0;
$nomorBaru = $maxNo + 1;

$sql = "INSERT INTO antrian (pasien_id, dokter_id, nomor_antrian, tanggal, keluhan, status)
        VALUES ($id_pasien, $dokter_id, $nomorBaru, '$today', '$keluhan', 'menunggu')";

if(mysqli_query($conn, $sql)){
    header("Location: antrian.php?success=Nomor+antrian+Anda+adalah+" . $nomorBaru);
} else {
    header("Location: antrian.php?error=1");
}
exit;
