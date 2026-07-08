<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: dokter.php");
    exit;
}

$id        = intval($_POST['id'] ?? 0);
$kode      = mysqli_real_escape_string($conn, trim($_POST['kode_dokter'] ?? ''));
$spesialis = mysqli_real_escape_string($conn, trim($_POST['spesialis'] ?? ''));
$no_hp     = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));

if($id <= 0 || $kode === ''){
    header("Location: edit_dokter.php?id=" . $id . "&error=1");
    exit;
}

// Validasi nomor HP: hanya angka, maksimal 12 digit
if($no_hp !== '' && (!ctype_digit($no_hp) || strlen($no_hp) > 12)){
    header("Location: edit_dokter.php?id=" . $id . "&error=hp");
    exit;
}

// Pastikan kode dokter tidak dipakai dokter lain
$cek = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE kode_dokter = '$kode' AND id_dokter != $id");
if($cek && mysqli_num_rows($cek) > 0){
    header("Location: edit_dokter.php?id=" . $id . "&error=kode");
    exit;
}

$sql = "UPDATE dokter SET kode_dokter = '$kode', spesialis = '$spesialis', no_hp = '$no_hp' WHERE id_dokter = $id";
mysqli_query($conn, $sql);

header("Location: dokter.php?success=Data+dokter+berhasil+diperbarui");
exit;
