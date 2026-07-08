<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: tambah_dokter.php");
    exit;
}

$user_id     = intval($_POST['user_id'] ?? 0);
$kode_dokter = mysqli_real_escape_string($conn, trim($_POST['kode_dokter'] ?? ''));
$spesialis   = mysqli_real_escape_string($conn, trim($_POST['spesialis'] ?? ''));
$no_hp       = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));

// Validasi wajib
if($user_id <= 0 || $kode_dokter === ''){
    header("Location: tambah_dokter.php?error=1");
    exit;
}

// Validasi nomor HP: hanya angka, maksimal 12 digit
if($no_hp !== '' && (!ctype_digit($no_hp) || strlen($no_hp) > 12)){
    header("Location: tambah_dokter.php?error=hp");
    exit;
}

// Pastikan user yang dipilih benar-benar ada, berperan dokter, dan belum terhubung
$cek = mysqli_query($conn,
    "SELECT u.id FROM users u
     WHERE u.id = $user_id AND u.role = 'dokter' AND u.id NOT IN (SELECT user_id FROM dokter)"
);
if(!$cek || mysqli_num_rows($cek) === 0){
    header("Location: tambah_dokter.php?error=1");
    exit;
}

// Pastikan kode dokter belum dipakai
$cekKode = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE kode_dokter = '$kode_dokter'");
if($cekKode && mysqli_num_rows($cekKode) > 0){
    header("Location: tambah_dokter.php?error=kode");
    exit;
}

$sql = "INSERT INTO dokter (user_id, kode_dokter, spesialis, no_hp) VALUES ($user_id, '$kode_dokter', '$spesialis', '$no_hp')";

if(mysqli_query($conn, $sql)){
    header("Location: dokter.php?success=Dokter+berhasil+ditambahkan");
} else {
    header("Location: tambah_dokter.php?error=1");
}
exit;
