<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "dokter"){
    header("Location: ../auth/login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: pasien.php");
    exit;
}

$pasien_id  = intval($_POST['pasien_id'] ?? 0);
$antrian_id = intval($_POST['antrian_id'] ?? 0);
$keluhan   = mysqli_real_escape_string($conn, trim($_POST['keluhan'] ?? ''));
$diagnosa  = mysqli_real_escape_string($conn, trim($_POST['diagnosa'] ?? ''));
$tindakan  = mysqli_real_escape_string($conn, trim($_POST['tindakan'] ?? ''));
$resep     = mysqli_real_escape_string($conn, trim($_POST['resep'] ?? ''));

// Validasi input wajib
if($pasien_id <= 0 || $keluhan === ''){
    $redirectBack = "pemeriksaan.php?id=" . $pasien_id . "&error=kosong";
    if($antrian_id > 0){ $redirectBack .= "&antrian_id=" . $antrian_id; }
    header("Location: " . $redirectBack);
    exit;
}

// Pastikan pasien memang ada
$cekPasien = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE id_pasien = " . $pasien_id);
if(!$cekPasien || mysqli_num_rows($cekPasien) === 0){
    header("Location: pasien.php?error=pasien_tidak_ada");
    exit;
}

// Cari id dokter yang sedang login
$dokter_user_id = intval($_SESSION['id']);
$get = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = " . $dokter_user_id);
$d = $get ? mysqli_fetch_assoc($get) : null;

if(!$d){
    // Akun dokter belum terhubung ke tabel dokter (belum dilengkapi oleh admin)
    header("Location: pasien.php?error=dokter_belum_terdaftar");
    exit;
}
$id_dokter = intval($d['id_dokter']);
$tanggal   = date('Y-m-d');

$sql = "INSERT INTO pemeriksaan (pasien_id, dokter_id, tanggal, keluhan, diagnosa, tindakan, resep)
        VALUES ($pasien_id, $id_dokter, '$tanggal', '$keluhan', '$diagnosa', '$tindakan', '$resep')";

if(mysqli_query($conn, $sql)){
    // Jika pemeriksaan ini berasal dari antrian, tandai antrian tsb sebagai selesai
    if($antrian_id > 0){
        mysqli_query($conn, "UPDATE antrian SET status = 'selesai'
            WHERE id_antrian = $antrian_id AND dokter_id = $id_dokter AND pasien_id = $pasien_id");
        header("Location: antrian.php?success=Pemeriksaan+berhasil+disimpan+%26+antrian+selesai");
    } else {
        header("Location: pasien.php?success=Pemeriksaan+berhasil+disimpan");
    }
} else {
    $redirectBack = "pemeriksaan.php?id=" . $pasien_id . "&error=gagal";
    if($antrian_id > 0){ $redirectBack .= "&antrian_id=" . $antrian_id; }
    header("Location: " . $redirectBack);
}
exit;
