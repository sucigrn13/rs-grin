<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: pasien.php");
    exit;
}

$id    = intval($_POST['id'] ?? 0);
$nik   = mysqli_real_escape_string($conn, trim($_POST['nik'] ?? ''));
$nama  = mysqli_real_escape_string($conn, trim($_POST['nama'] ?? ''));
$jk    = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin'] ?? ''));
$no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));

if($id <= 0 || $nik === '' || $nama === ''){
    header("Location: edit_pasien.php?id=" . $id . "&error=1");
    exit;
}

// Validasi nomor HP: hanya angka, maksimal 12 digit
if($no_hp !== '' && (!ctype_digit($no_hp) || strlen($no_hp) > 12)){
    header("Location: edit_pasien.php?id=" . $id . "&error=hp");
    exit;
}

// Pastikan NIK tidak dipakai pasien lain
$cek = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE nik = '$nik' AND id_pasien != $id");
if($cek && mysqli_num_rows($cek) > 0){
    header("Location: edit_pasien.php?id=" . $id . "&error=nik");
    exit;
}

mysqli_query($conn, "UPDATE pasien SET nik = '$nik', nama = '$nama', jenis_kelamin = '$jk', no_hp = '$no_hp' WHERE id_pasien = $id");

// Sinkronkan nama ke akun user terkait (jika ada)
mysqli_query($conn, "UPDATE users u JOIN pasien p ON u.id = p.user_id SET u.nama = '$nama' WHERE p.id_pasien = $id");

header("Location: pasien.php?success=Data+pasien+berhasil+diperbarui");
exit;
