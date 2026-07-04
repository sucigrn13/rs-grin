<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: video.php");
    exit;
}

/**
 * Ambil ID video YouTube dari berbagai format link, atau kembalikan
 * apa adanya jika yang dimasukkan memang sudah berupa ID.
 */
function ekstrak_youtube_id($input){
    $input = trim($input);
    if(preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{6,15})/', $input, $m)){
        return $m[1];
    }
    if(preg_match('/^[A-Za-z0-9_-]{6,15}$/', $input)){
        return $input;
    }
    return null;
}

$judul      = trim($_POST['judul'] ?? '');
$deskripsi  = trim($_POST['deskripsi'] ?? '');
$kategori   = trim($_POST['kategori'] ?? 'Umum');
$youtube_id = ekstrak_youtube_id($_POST['youtube_url'] ?? '');

if($judul === '' || !$youtube_id){
    header("Location: tambah_video.php?error=1");
    exit;
}

$judul_safe     = mysqli_real_escape_string($conn, $judul);
$deskripsi_safe = mysqli_real_escape_string($conn, $deskripsi);
$kategori_safe  = mysqli_real_escape_string($conn, $kategori);
$youtube_safe   = mysqli_real_escape_string($conn, $youtube_id);

$sql = "INSERT INTO video_edukasi (judul, deskripsi, youtube_id, kategori) VALUES ('$judul_safe', '$deskripsi_safe', '$youtube_safe', '$kategori_safe')";

if(mysqli_query($conn, $sql)){
    header("Location: video.php?success=Video+berhasil+ditambahkan");
} else {
    header("Location: tambah_video.php?error=1");
}
exit;
