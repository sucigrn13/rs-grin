<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "dokter"){
    header("Location: ../auth/login.php");
    exit;
}

$id_antrian = intval($_GET['id'] ?? 0);
$aksi = $_GET['aksi'] ?? '';

$dokter_user_id = intval($_SESSION['id']);
$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = $dokter_user_id");
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;

if(!$dokterRow || $id_antrian <= 0){
    header("Location: antrian.php");
    exit;
}
$id_dokter = intval($dokterRow['id_dokter']);
$today = date('Y-m-d');

// Pastikan antrian ini memang milik dokter yang sedang login
$cek = mysqli_query($conn, "SELECT * FROM antrian WHERE id_antrian = $id_antrian AND dokter_id = $id_dokter");
$row = $cek ? mysqli_fetch_assoc($cek) : null;

if($row){
    if($aksi === 'panggil' && $row['status'] === 'menunggu'){
        // Selesaikan otomatis antrian lain yang masih berstatus 'dipanggil' agar hanya 1 aktif
        mysqli_query($conn, "UPDATE antrian SET status = 'selesai'
            WHERE dokter_id = $id_dokter AND tanggal = '$today' AND status = 'dipanggil'");
        mysqli_query($conn, "UPDATE antrian SET status = 'dipanggil' WHERE id_antrian = $id_antrian");
        header("Location: antrian.php?success=Nomor+" . $row['nomor_antrian'] . "+dipanggil");
        exit;
    } elseif($aksi === 'selesai' && in_array($row['status'], ['dipanggil','menunggu'])){
        mysqli_query($conn, "UPDATE antrian SET status = 'selesai' WHERE id_antrian = $id_antrian");
        header("Location: antrian.php?success=Antrian+ditandai+selesai");
        exit;
    } elseif($aksi === 'batal' && $row['status'] !== 'selesai'){
        mysqli_query($conn, "UPDATE antrian SET status = 'batal' WHERE id_antrian = $id_antrian");
        header("Location: antrian.php?success=Antrian+dibatalkan");
        exit;
    }
}

header("Location: antrian.php");
exit;
