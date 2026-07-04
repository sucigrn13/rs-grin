<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

$id = intval($_GET['id'] ?? 0);
if($id > 0){
    mysqli_query($conn, "DELETE FROM video_edukasi WHERE id_video = $id");
}
header("Location: video.php?success=Video+berhasil+dihapus");
exit;
