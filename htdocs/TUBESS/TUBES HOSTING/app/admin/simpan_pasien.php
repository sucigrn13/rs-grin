<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: tambah_pasien.php");
    exit;
}

$user_id = intval($_POST['user_id'] ?? 0);
$nik     = mysqli_real_escape_string($conn, trim($_POST['nik'] ?? ''));
$jk      = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin'] ?? ''));
$no_hp   = mysqli_real_escape_string($conn, trim($_POST['no_hp'] ?? ''));

// Validasi wajib
if($user_id <= 0 || $nik === '' || $jk === ''){
    header("Location: tambah_pasien.php?error=1");
    exit;
}

// Validasi nomor HP: hanya angka, maksimal 12 digit
if($no_hp !== '' && (!ctype_digit($no_hp) || strlen($no_hp) > 12)){
    header("Location: tambah_pasien.php?error=hp");
    exit;
}

// Pastikan user yang dipilih benar-benar ada, berperan pasien, dan belum punya profil
$cekUser = mysqli_query($conn,
    "SELECT nama FROM users
     WHERE id = $user_id AND role = 'pasien' AND id NOT IN (SELECT user_id FROM pasien WHERE user_id IS NOT NULL)"
);
$u = $cekUser ? mysqli_fetch_assoc($cekUser) : null;

if(!$u){
    header("Location: tambah_pasien.php?error=user");
    exit;
}
$nama = mysqli_real_escape_string($conn, $u['nama']);

// Cek NIK belum dipakai pasien lain
$cekNik = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE nik = '$nik'");
if($cekNik && mysqli_num_rows($cekNik) > 0){
    header("Location: tambah_pasien.php?error=nik");
    exit;
}

$sql = "INSERT INTO pasien (user_id, nik, nama, jenis_kelamin, no_hp) VALUES ($user_id, '$nik', '$nama', '$jk', '$no_hp')";

if(mysqli_query($conn, $sql)){
    header("Location: pasien.php?success=Pasien+berhasil+ditambahkan");
} else {
    header("Location: tambah_pasien.php?error=1");
}
exit;
