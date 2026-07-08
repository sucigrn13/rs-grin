<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: video.php");
    exit;
}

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

$id_video   = intval($_POST['id_video'] ?? 0);
$judul      = trim($_POST['judul'] ?? '');
$deskripsi  = trim($_POST['deskripsi'] ?? '');
$kategori   = trim($_POST['kategori'] ?? 'Umum');
$youtube_id = ekstrak_youtube_id($_POST['youtube_url'] ?? '');

if($id_video <= 0 || $judul === '' || !$youtube_id){
    header("Location: edit_video.php?id=$id_video&error=1");
    exit;
}

$judul_safe     = mysqli_real_escape_string($conn, $judul);
$deskripsi_safe = mysqli_real_escape_string($conn, $deskripsi);
$kategori_safe  = mysqli_real_escape_string($conn, $kategori);
$youtube_safe   = mysqli_real_escape_string($conn, $youtube_id);

$sql = "UPDATE video_edukasi SET judul='$judul_safe', deskripsi='$deskripsi_safe', kategori='$kategori_safe', youtube_id='$youtube_safe' WHERE id_video = $id_video";

mysqli_query($conn, $sql);
header("Location: video.php?success=Video+berhasil+diperbarui");
exit;
